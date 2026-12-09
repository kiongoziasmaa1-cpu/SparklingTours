<?php

namespace App\Http\Controllers;

use App\Models\CatalogItem;
use App\Models\Inquiry;
use App\Models\MediaAsset;
use App\Models\Page;
use App\Models\Region;
use App\Models\SiteSetting;
use App\Models\TransportRoute;
use App\Services\CaptchaVerifier;
use App\Services\OutboxService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicController extends Controller
{
    public function home()
    {
        $destinationRegions = Region::with(['items' => fn ($query) => $query
            ->published()
            ->where('kind', 'destination')
            ->with('media')
            ->orderBy('name')])
            ->whereIn('slug', ['zanzibar', 'mainland'])
            ->orderByRaw("CASE slug WHEN 'zanzibar' THEN 0 ELSE 1 END")
            ->get();

        return view('public.home', [
            'destinationRegions' => $destinationRegions,
        ]);
    }

    public function gallery()
    {
        $galleries = MediaAsset::where('gallery', true)
            ->whereHas('region', fn ($query) => $query->where('slug', 'zanzibar'))
            ->orderBy('location')
            ->orderBy('sort_order')
            ->get()
            ->groupBy(fn (MediaAsset $photo) => $photo->location ?: 'Zanzibar');

        return view('public.gallery', ['galleries' => $galleries]);
    }

    public function catalog(Request $r, ?string $region = null, ?string $category = null)
    {
        $regionModel = $region ? Region::where('slug', $region)->firstOrFail() : null;
        $map = ['destinations' => 'destination', 'activities' => 'activity', 'travel-guide' => 'guide'];
        if (($category ?? 'tours') === 'tours') {
            $regionQuery = function (string $kind) use ($regionModel) {
                $query = CatalogItem::published()->where('kind', $kind)->with(['media', 'region', 'images']);
                if ($regionModel) {
                    $query->where('region_id', $regionModel->id);
                }

                return $query->orderBy('name');
            };

            return view('public.catalog', [
                'region' => $regionModel,
                'category' => 'tours',
                'tours' => $regionQuery('tour')->paginate(9, ['*'], 'tours_page'),
                'activities' => $regionQuery('activity')->paginate(9, ['*'], 'activities_page'),
            ]);
        }
        abort_unless(isset($map[$category ?? 'tours']), 404);
        $q = CatalogItem::published()->where('kind', $map[$category ?? 'tours'])->with(['media', 'region']);
        if ($regionModel) {
            $q->where('region_id', $regionModel->id);
        }

        return view('public.catalog', ['items' => $q->orderBy('name')->paginate(9), 'region' => $regionModel, 'category' => $category ?? 'tours']);
    }

    public function detail(string $slug)
    {
        return view('public.detail', ['item' => CatalogItem::published()->where('kind', '!=', 'food')->with(['media', 'region', 'images'])->where('slug', $slug)->firstOrFail()]);
    }

    public function transport(Request $r)
    {
        $routes = TransportRoute::where('published', true)
            ->with(['region', 'activeFares'])
            ->orderBy('name')
            ->get();

        return view('public.transport', ['routes' => $routes]);
    }

    public function page(string $slug)
    {
        return view('public.page', ['page' => Page::where('slug', $slug)->where('published', true)->firstOrFail()]);
    }

    public function contact(Request $request)
    {
        $route = $request->filled('route')
            ? TransportRoute::where('slug', $request->string('route'))->where('published', true)->first()
            : null;

        return view('public.contact', compact('route'));
    }

    public function sendContact(Request $r, CaptchaVerifier $captcha)
    {
        $d = $r->validate(['name' => 'required|string|max:150', 'email' => 'required|email:rfc|max:190', 'message' => 'required|string|min:10|max:3000', 'terms' => 'accepted', 'website' => 'nullable|string|max:0']);
        $captcha->verify($r->input('cf-turnstile-response'), 'contact', $r->ip());
        DB::transaction(function () use ($d) {
            Inquiry::create(collect($d)->only(['name', 'email', 'message'])->all());
            if ($email = SiteSetting::valueFor('notification_email')) {
                app(OutboxService::class)->create($email, 'New website enquiry', ['type' => 'contact', 'name' => $d['name'], 'email' => $d['email'], 'message' => $d['message']]);
            }
        });
        app(OutboxService::class)->dispatchPending();

        $phone = preg_replace('/\D+/', '', (string) SiteSetting::valueFor('whatsapp', '+255776567456'));
        $whatsappMessage = "Website enquiry\nName: {$d['name']}\nEmail: {$d['email']}\n\nMessage:\n{$d['message']}";

        return redirect()->away('https://wa.me/'.$phone.'?text='.rawurlencode($whatsappMessage));
    }

    public function credits()
    {
        $credits = json_decode(file_get_contents(public_path('images/credits.json')), true, flags: JSON_THROW_ON_ERROR);
        $settings = SiteSetting::where('key', 'like', 'credit_photo_%')->pluck('value', 'key');
        $metadata = SiteSetting::where('key', 'like', 'credit_meta_%')->pluck('value', 'key');
        $assets = MediaAsset::whereIn('id', $settings->filter()->values())->get()->keyBy('id');
        foreach ($credits as &$photo) {
            $asset = $assets->get($settings->get('credit_photo_'.$photo['filename']));
            $photo['image_url'] = $asset?->url() ?? asset('images/'.$photo['filename']);
            foreach (['title', 'caption', 'author', 'author_url', 'source_url', 'license', 'license_url', 'changes', 'conditions'] as $field) {
                $photo[$field] = $metadata->get('credit_meta_'.$photo['filename'].'_'.$field, $photo[$field]);
            }
        }
        unset($photo);

        return view('public.credits', ['credits' => $credits]);
    }

    public function sitemap()
    {
        $urls = [url('/'), route('transport.index'), route('tours.index')];
        foreach (CatalogItem::published()->where('kind', '!=', 'food')->get() as $item) {
            $urls[] = route('catalog.detail', $item->slug);
        } foreach (Page::where('published', true)->get() as $p) {
            $urls[] = route('pages.show', $p->slug);
        }

return response()->view('public.sitemap',['urls' => $urls])->header('Content-Type','application/xml');
    }
}
