<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentRevision;
use App\Models\MediaAsset;
use App\Models\Region;
use App\Models\SiteSetting;
use App\Services\Audit;
use App\Services\MediaLibrary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ContentEditorController extends Controller
{
    public function gallery()
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $region = Region::where('slug', 'zanzibar')->firstOrFail();

        return view('admin.gallery-content', [
            'photos' => MediaAsset::where('gallery', true)->where('region_id', $region->id)->orderBy('sort_order')->paginate(24),
        ]);
    }

    public function uploadGallery(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403);
        $data = $request->validate([
            'image' => 'required|file|image|mimes:jpg,jpeg,png,webp|max:10240|dimensions:max_width=6000,max_height=6000',
            'alt' => 'nullable|string|max:190',
            'location' => 'nullable|string|max:120',
        ], [
            'image.uploaded' => 'The image did not reach the server. Choose an image under 10 MB.',
        ]);
        $region = Region::where('slug', 'zanzibar')->firstOrFail();
        $asset = MediaAsset::create([
            'path' => app(MediaLibrary::class)->store($request->file('image')),
            'alt' => trim((string) ($data['alt'] ?? '')) ?: Str::limit($request->file('image')->getClientOriginalName(), 190, ''),
            'region_id' => $region->id,
            'location' => $data['location'] ?? null,
            'gallery' => true,
            'sort_order' => (int) MediaAsset::where('gallery', true)->where('region_id', $region->id)->max('sort_order') + 1,
        ]);
        Audit::record('media.uploaded', $asset, ['gallery' => true]);

        return redirect()->route('admin.gallery')->with('status', 'Gallery photo uploaded.');
    }

    public function updateGallery(Request $request, MediaAsset $asset)
    {
        abort_unless($request->user()->isAdmin(), 403);
        abort_unless($asset->gallery, 404);
        $data = $request->validate([
            'image' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:10240|dimensions:max_width=6000,max_height=6000',
            'alt' => 'required|string|max:190',
            'location' => 'nullable|string|max:120',
            'sort_order' => 'required|integer|min:0|max:10000',
        ]);
        if ($request->hasFile('image')) {
            $oldPath = $asset->path;
            $data['path'] = app(MediaLibrary::class)->store($request->file('image'));
            SiteSetting::whereIn('key', ['hero_path', 'about_path', 'fallback_path', 'logo_path'])
                ->where('value', $oldPath)
                ->update(['value' => $data['path']]);
        }
        $data['region_id'] = Region::where('slug', 'zanzibar')->firstOrFail()->id;
        $data['gallery'] = true;
        $asset->update($data);
        Audit::record('media.updated', $asset, ['gallery' => true]);

        return redirect()->route('admin.gallery')->with('status', 'Gallery photo updated.');
    }

    public function deleteGallery(MediaAsset $asset)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        abort_unless($asset->gallery, 404);
        $asset->update(['gallery' => false]);
        Audit::record('media.removed_from_gallery', $asset);

        return redirect()->route('admin.gallery')->with('status', 'Photo removed from the public gallery.');
    }

    public function contentHub()
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        return view('admin.add-content');
    }

    public function save(Request $request): JsonResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $data = $request->validate([
            'items' => 'required|array|min:1|max:300',
            'items.*.page' => 'required|string|max:255',
            'items.*.path' => 'required|string|max:1500',
            'items.*.type' => 'required|in:text,image,remove',
            'items.*.value' => 'nullable|string|max:6000',
            'items.*.asset_id' => 'nullable|integer|exists:media_assets,id',
            'items.*.alt' => 'nullable|string|max:190',
        ]);

        $snapshot = ContentRevision::query()->latest('id')->first()?->snapshot ?? [];
        foreach ($data['items'] as $item) {
            $page = $this->editablePage($item['page']);
            $path = $item['path'];
            $selectorPattern = '/^body>(?:[a-z][a-z0-9-]*(?:\.[A-Za-z][A-Za-z0-9_-]*)?:nth-of-type\(\d+\)|#[A-Za-z][A-Za-z0-9_-]*)(?:>(?:[a-z][a-z0-9-]*(?:\.[A-Za-z][A-Za-z0-9_-]*)?:nth-of-type\(\d+\)|#[A-Za-z][A-Za-z0-9_-]*))*$/D';
            abort_unless(preg_match($selectorPattern, $path) === 1, 422, 'Invalid content selector.');
            if ($item['type'] === 'text') {
                abort_unless(array_key_exists('value', $item), 422, 'Text content is missing.');
                $snapshot[$page][$path] = ['type' => 'text', 'value' => $item['value']];
            } elseif ($item['type'] === 'image') {
                abort_unless(! empty($item['asset_id']), 422, 'Choose an image before saving.');
                $asset = MediaAsset::findOrFail($item['asset_id']);
                $snapshot[$page][$path] = [
                    'type' => 'image',
                    'src' => '/'.$asset->path,
                    'alt' => $item['alt'] ?? $asset->alt,
                ];
            } else {
                $snapshot[$page][$path] = ['type' => 'remove'];
            }
        }

        $revision = DB::transaction(function () use ($request, $snapshot, $data): ContentRevision {
            $revision = ContentRevision::create([
                'user_id' => $request->user()->id,
                'snapshot' => $snapshot,
            ]);
            Audit::record('content.saved', $revision, ['changes' => count($data['items'])]);

            return $revision;
        });
        app()->forgetInstance('site.context');

        return response()->json(['saved' => count($data['items']), 'revision' => $revision->id]);
    }

    public function upload(Request $request): JsonResponse
    {
        abort_unless($request->user()->isAdmin(), 403);
        $data = $request->validate([
            'image' => 'required|file|image|mimes:jpg,jpeg,png,webp|max:10240|dimensions:max_width=6000,max_height=6000',
            'alt' => 'nullable|string|max:190',
        ], [
            'image.uploaded' => 'The image did not reach the server. Choose an image under 10 MB.',
        ]);

        $asset = MediaAsset::create([
            'path' => app(MediaLibrary::class)->store($request->file('image')),
            'alt' => trim((string) ($data['alt'] ?? '')) ?: $request->file('image')->getClientOriginalName(),
            'gallery' => false,
            'sort_order' => 0,
        ]);
        Audit::record('media.uploaded', $asset, ['source' => 'visual_content_editor']);

        return response()->json([
            'asset_id' => $asset->id,
            'url' => $asset->url(),
            'alt' => $asset->alt,
        ]);
    }

    private function editablePage(string $page): string
    {
        if ($page === '*') {
            return '*';
        }

        $path = parse_url($page, PHP_URL_PATH);
        abort_unless(is_string($path) && str_starts_with($path, '/') && ! str_starts_with($path, '//'), 422, 'Invalid page path.');

        $isPage = $path === '/'
            || preg_match('#^/(tours|transport|gallery|contact|about|privacy|terms|photo-credits|plan-your-trip)/?$#', $path)
            || preg_match('#^/(transport|book-tour)/[^/]+/?$#', $path)
            || preg_match('#^/explore/[^/]+/[^/]+/?$#', $path)
            || preg_match('#^/experience/[^/]+/?$#', $path);
        abort_unless($isPage, 422, 'This page cannot be edited here.');

        return rtrim($path, '/') ?: '/';
    }
}