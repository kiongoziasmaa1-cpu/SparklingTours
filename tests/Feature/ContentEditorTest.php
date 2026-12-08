<?php

namespace Tests\Feature;

use App\Models\ContentRevision;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class ContentEditorTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = 'admin'): User
    {
        return User::create([
            'name' => 'Website Editor',
            'email' => 'editor-'.Str::random(8).'@example.test',
            'password' => 'Test-only-secure-passphrase!',
            'role' => $role,
            'active' => true,
        ]);
    }

    public function test_admin_can_save_visual_content_and_the_public_site_uses_the_saved_revision(): void
    {
        $this->actingAs($this->user())->postJson(route('admin.content-editor.save'), [
            'items' => [[
                'page' => '/',
                'path' => 'body>#discover-heading',
                'type' => 'text',
                'value' => 'Updated homepage heading',
            ]],
        ])->assertOk()->assertJsonPath('saved', 1);

        $this->assertSame(
            'Updated homepage heading',
            ContentRevision::query()->latest('id')->firstOrFail()->snapshot['/']['body>#discover-heading']['value']
        );
        $this->get('/')->assertOk()->assertSee('id="site-visual-content"', false)->assertSee('Updated homepage heading');
    }

    public function test_admin_can_save_global_footer_and_dynamic_public_page_content(): void
    {
        $this->actingAs($this->user())->postJson(route('admin.content-editor.save'), [
            'items' => [
                [
                    'page' => '*',
                    'path' => 'body>footer:nth-of-type(1)>p:nth-of-type(1)',
                    'type' => 'text',
                    'value' => 'Updated shared footer copy',
                ],
                [
                    'page' => '/experience/example-tour',
                    'path' => 'body>main:nth-of-type(1)>p:nth-of-type(1)',
                    'type' => 'text',
                    'value' => 'Updated tour page copy',
                ],
            ],
        ])->assertOk()->assertJsonPath('saved', 2);

        $snapshot = ContentRevision::query()->latest('id')->firstOrFail()->snapshot;
        $this->assertSame('Updated shared footer copy', $snapshot['*']['body>footer:nth-of-type(1)>p:nth-of-type(1)']['value']);
        $this->assertSame('Updated tour page copy', $snapshot['/experience/example-tour']['body>main:nth-of-type(1)>p:nth-of-type(1)']['value']);
    }

    public function test_admin_can_save_content_for_all_public_website_pages(): void
    {
        $pages = [
            '/',
            '/tours',
            '/explore/zanzibar/tours',
            '/experience/example-tour',
            '/book-tour/example-tour',
            '/transport',
            '/transport/airport-transfer',
            '/plan-your-trip',
            '/gallery',
            '/contact',
            '/about',
            '/privacy',
            '/terms',
            '/photo-credits',
        ];
        $items = array_map(fn (string $page): array => [
            'page' => $page,
            'path' => 'body>p:nth-of-type(1)',
            'type' => 'text',
            'value' => 'Updated public page content',
        ], $pages);

        $this->actingAs($this->user())
            ->postJson(route('admin.content-editor.save'), ['items' => $items])
            ->assertOk()
            ->assertJsonPath('saved', count($pages));
    }

    public function test_booking_and_admin_pages_cannot_be_edited_in_the_visual_editor(): void
    {
        foreach (['/admin', '/booking/review/test-draft', '/login'] as $page) {
            $this->actingAs($this->user())->postJson(route('admin.content-editor.save'), [
                'items' => [[
                    'page' => $page,
                    'path' => 'body>p:nth-of-type(1)',
                    'type' => 'text',
                    'value' => 'Not allowed',
                ]],
            ])->assertUnprocessable();
        }

        $this->assertDatabaseCount('content_revisions', 0);
    }

    public function test_guide_cannot_save_visual_content(): void
    {
        $this->actingAs($this->user('guide'))->postJson(route('admin.content-editor.save'), [
            'items' => [[
                'page' => '/',
                'path' => 'body>#discover-heading',
                'type' => 'text',
                'value' => 'Not allowed',
            ]],
        ])->assertForbidden();

        $this->assertDatabaseCount('content_revisions', 0);
    }

    public function test_admin_cannot_save_an_invalid_content_selector(): void
    {
        $this->actingAs($this->user())->postJson(route('admin.content-editor.save'), [
            'items' => [[
                'page' => '/',
                'path' => 'body>main,script',
                'type' => 'text',
                'value' => 'Invalid selector',
            ]],
        ])->assertUnprocessable();

        $this->assertDatabaseCount('content_revisions', 0);
    }

    public function test_staff_can_update_their_profile_and_password(): void
    {
        $user = $this->user('guide');

        $this->actingAs($user)->patch(route('admin.profile.update'), [
            'name' => 'Updated Staff Name',
            'email' => 'updated-staff@example.test',
            'password' => 'Another-secure-passphrase!',
            'password_confirmation' => 'Another-secure-passphrase!',
        ])->assertRedirect(route('admin.profile'));

        $user->refresh();
        $this->assertSame('Updated Staff Name', $user->name);
        $this->assertSame('updated-staff@example.test', $user->email);
        $this->assertTrue(Hash::check('Another-secure-passphrase!', $user->password));
    }
}