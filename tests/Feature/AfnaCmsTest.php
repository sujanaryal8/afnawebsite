<?php

namespace Tests\Feature;

use App\Models\Ambassador;
use App\Models\ContactMessage;
use App\Models\GalleryItem;
use App\Models\NewsEvent;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

class AfnaCmsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_requires_an_authenticated_admin_user(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));

        $this->actingAs(User::factory()->create(['is_admin' => false]))
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_change_login_email_and_password(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@afna.test',
            'password' => Hash::make('Current-pass123!'),
            'is_admin' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.email.update'), [
                'email' => 'new-admin@example.test',
                'current_password' => 'Current-pass123!',
            ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('success', 'Login email changed successfully.');

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'email' => 'new-admin@example.test']);

        $this->post(route('admin.password.update'), [
            'current_password' => 'Current-pass123!',
            'password' => 'New-admin-pass456!',
            'password_confirmation' => 'New-admin-pass456!',
        ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('success', 'Password changed successfully.');

        $this->assertTrue(Hash::check('New-admin-pass456!', $admin->fresh()->password));

        auth()->logout();
        $this->post(route('admin.login.store'), [
            'email' => 'new-admin@example.test',
            'password' => 'New-admin-pass456!',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_full_collection_pages_show_all_managed_content(): void
    {
        Ambassador::create([
            'name' => 'Ambassador Example',
            'full_post' => 'Former Ambassador to Exampleland',
            'bio' => 'A detailed diplomatic biography.',
        ]);
        NewsEvent::create([
            'title' => 'AFNA full news item',
            'description' => 'The complete news story.',
        ]);
        GalleryItem::create([
            'title' => 'AFNA full gallery item',
            'image' => '/storage/images/example.jpg',
        ]);

        $this->get(route('profiles.index'))
            ->assertOk()
            ->assertSee('Ambassador Example')
            ->assertSee('A detailed diplomatic biography.');
        $this->get(route('news.index'))
            ->assertOk()
            ->assertSee('AFNA full news item')
            ->assertSee('The complete news story.');
        $this->get(route('gallery.index'))
            ->assertOk()
            ->assertSee('AFNA full gallery item')
            ->assertSee('/storage/images/example.jpg');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('profiles.index'))
            ->assertSee(route('news.index'))
            ->assertSee(route('gallery.index'));

        foreach (['home', 'profiles.index', 'news.index', 'gallery.index'] as $routeName) {
            $this->get(route($routeName))
                ->assertOk()
                ->assertSee('id="brandLogoContainer"', false)
                ->assertSee('id="mobileMenuBtn"', false)
                ->assertSee('Profile of Members');
        }
    }

    public function test_public_content_api_is_cors_scoped_and_returns_absolute_image_urls(): void
    {
        config([
            'cors.allowed_origins' => ['https://sujanaryal8.github.io'],
            'app.url' => 'https://cms.example.test',
            'filesystems.disks.public.url' => 'https://cms.example.test/storage',
        ]);
        SiteSetting::create([
            'key' => 'branding',
            'value' => ['logo' => '/storage/images/logo.png'],
        ]);
        SiteSetting::create([
            'key' => 'popups',
            'value' => [['popup_image' => '/storage/images/notice.jpg']],
        ]);

        $allowedResponse = $this->getJson(route('api.site-content'), [
            'Origin' => 'https://sujanaryal8.github.io',
        ])
            ->assertOk()
            ->assertHeader('Access-Control-Allow-Origin', 'https://sujanaryal8.github.io');
        $this->assertStringContainsString('no-store', (string) $allowedResponse->headers->get('Cache-Control'));

        $this->assertSame(
            'https://cms.example.test/storage/images/logo.png',
            $allowedResponse->json('branding.logo'),
        );
        $this->assertSame(
            'https://cms.example.test/storage/images/notice.jpg',
            $allowedResponse->json('popups.0.popup_image'),
        );
        $this->assertArrayNotHasKey('users', $allowedResponse->json());
        $this->assertArrayNotHasKey('contact_messages', $allowedResponse->json());

        $blockedResponse = $this->getJson(route('api.site-content'), [
            'Origin' => 'https://untrusted.example',
        ])
            ->assertOk()
            ->assertHeader('Access-Control-Allow-Origin', 'https://sujanaryal8.github.io');
        $this->assertNotSame(
            'https://untrusted.example',
            $blockedResponse->headers->get('Access-Control-Allow-Origin'),
        );
    }

    public function test_admin_can_save_site_content_and_the_homepage_uses_it(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('profilesPageTitle')
            ->assertSee('newsPageDescription')
            ->assertSee('galleryPageTitle');

        $content = $this->validContent();
        $content['theme']['primary'] = '#123456';
        $content['texts']['heroTagline'] = 'Updated AFNA headline';
        $content['texts']['profilesPageTitle'] = 'Editable profile directory';
        $content['texts']['newsPageDescription'] = 'Editable news introduction';
        $content['texts']['galleryPageTitle'] = 'Editable photo collection';
        $content['members'] = [[
            'name' => 'CMS Ambassador',
            'short_name' => 'CMS Ambassador',
            'host_mission' => 'CMS Testland',
            'full_post' => 'Ambassador to CMS Testland',
            'summary' => 'CMS profile summary',
            'bio' => 'CMS full diplomatic biography',
        ]];
        $content['news_events'] = [[
            'category' => 'News',
            'title' => 'CMS News Story',
            'description' => 'CMS full news story',
            'link_text' => 'Read more',
            'link_url' => 'https://example.test/afna-news',
            'icon' => 'fa-newspaper',
            'header_style' => 'primary',
            'external' => true,
        ]];
        $content['gallery'] = [[
            'image' => '/storage/images/cms-photo.jpg',
            'title' => 'CMS Gallery Photo',
            'tag' => 'CMS Event',
        ]];

        $this->actingAs($admin)
            ->postJson(route('admin.content.update'), $content)
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->assertSame('#123456', SiteSetting::where('key', 'theme')->firstOrFail()->value['primary']);
        $this->get('/')
            ->assertOk()
            ->assertSee('Updated AFNA headline')
            ->assertSee('#123456')
            ->assertSee(route('profiles.index'))
            ->assertSee(route('news.index'))
            ->assertSee(route('gallery.index'));
        $this->get(route('profiles.index'))
            ->assertOk()
            ->assertSee('Editable profile directory')
            ->assertSee('CMS Ambassador')
            ->assertSee('CMS full diplomatic biography')
            ->assertSee('Full Profile');
        $this->get(route('news.index'))
            ->assertOk()
            ->assertSee('Editable news introduction')
            ->assertSee('CMS News Story')
            ->assertSee('CMS full news story')
            ->assertSee('Read more')
            ->assertSee('https://example.test/afna-news');
        $this->get(route('gallery.index'))
            ->assertOk()
            ->assertSee('Editable photo collection')
            ->assertSee('CMS Gallery Photo')
            ->assertSee('/storage/images/cms-photo.jpg')
            ->assertSee('data-gallery-open', false)
            ->assertSee('galleryLightbox');
    }

    public function test_content_rejects_more_than_two_popups(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $content = $this->validContent();
        $content['popups'] = [[], [], []];

        $this->actingAs($admin)
            ->postJson(route('admin.content.update'), $content)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('popups');
    }

    public function test_portable_backup_can_restore_site_content(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('images/old.jpg', 'old image');
        $admin = User::factory()->create(['is_admin' => true]);
        SiteSetting::create(['key' => 'theme', 'value' => ['primary' => '#123456']]);

        $tables = [];
        foreach ([
            'users',
            'site_settings',
            'executive_committee',
            'ambassadors',
            'news_events',
            'gallery_items',
            'contact_messages',
        ] as $table) {
            $tables[$table] = DB::table($table)->get()
                ->map(static fn (object $row): array => (array) $row)
                ->all();
        }

        $zipPath = tempnam(sys_get_temp_dir(), 'afna-backup-');
        try {
            $archive = new ZipArchive;
            $this->assertTrue($archive->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true);
            $archive->addFromString('database/content.json', json_encode(
                ['version' => 1, 'tables' => $tables],
                JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE,
            ));
            $archive->addFromString('storage/app/public/images/restored.jpg', 'restored image');
            $archive->close();

            SiteSetting::updateOrCreate(['key' => 'theme'], ['value' => ['primary' => '#FFFFFF']]);
            $file = new UploadedFile($zipPath, 'backup.zip', 'application/zip', null, true);

            $this->actingAs($admin)
                ->post(route('admin.restore'), ['backup' => $file])
                ->assertRedirect(route('admin.dashboard'));

            $this->assertSame('#123456', SiteSetting::where('key', 'theme')->firstOrFail()->value['primary']);
            Storage::disk('public')->assertMissing('images/old.jpg');
            Storage::disk('public')->assertExists('images/restored.jpg');
            $this->assertSame('restored image', Storage::disk('public')->get('images/restored.jpg'));
        } finally {
            if (is_file($zipPath)) {
                unlink($zipPath);
            }
        }
    }

    public function test_backup_download_includes_public_storage_files(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('images/portrait.jpg', 'image contents');
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)
            ->get(route('admin.backup'))
            ->assertOk()
            ->assertDownload();
        $archivePath = $response->baseResponse->getFile()->getPathname();

        try {
            $archive = new ZipArchive;
            $this->assertTrue($archive->open($archivePath) === true);
            $this->assertSame(
                'image contents',
                $archive->getFromName('storage/app/public/images/portrait.jpg'),
            );
            $archive->close();
        } finally {
            if (is_file($archivePath)) {
                unlink($archivePath);
            }
        }
    }

    public function test_contact_form_saves_a_message_and_uploads_use_safe_public_paths(): void
    {
        Storage::fake('public');

        $this->postJson(route('contact.store'), [
            'name' => 'Test Visitor',
            'email' => 'visitor@example.test',
            'subject' => 'Question',
            'message' => 'Please contact me.',
        ])->assertCreated()->assertJson(['ok' => true]);

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'visitor@example.test',
            'subject' => 'Question',
        ]);

        $upload = $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->post(route('admin.upload'), ['image' => UploadedFile::fake()->image('hero.png', 2501, 900)])
            ->assertCreated()
            ->assertJsonStructure(['path']);

        $path = $upload->json('path');
        $this->assertMatchesRegularExpression('~^/storage/images/[0-9a-f-]+\.png$~i', $path);
        $storedImage = Storage::disk('public')->path(str_replace('/storage/', '', $path));
        Storage::disk('public')->assertExists(str_replace('/storage/', '', $path));
        $dimensions = getimagesize($storedImage);
        $this->assertLessThanOrEqual(2000, max($dimensions[0], $dimensions[1]));

        $this->postJson(route('admin.upload'), [
            'image' => UploadedFile::fake()->create('too-large.png', 6145, 'image/png'),
        ])->assertUnprocessable();

        $this->postJson(route('admin.upload'), [
            'image' => UploadedFile::fake()->create('not-an-image.jpg', 10, 'image/jpeg'),
        ])->assertUnprocessable()
            ->assertJson(['message' => 'Choose a valid JPG, PNG, WEBP or GIF image.']);

        $this->assertSame(1, ContactMessage::count());
    }

    private function validContent(): array
    {
        return [
            'theme' => [
                'primary' => '#0B3B8C',
                'accent' => '#1D63DC',
                'dark' => '#061E4A',
                'light' => '#EBF3FF',
                'crimson' => '#DC143C',
                'pageBg' => '#F8FAFC',
                'secA' => '#FFFFFF',
                'secB' => '#F8FAFC',
                'footerBg' => '#020617',
                'fontHead' => 'Plus Jakarta Sans',
                'fontBody' => 'Plus Jakarta Sans',
                'fontSerif' => 'Merriweather',
            ],
            'branding' => ['site_title' => 'AFNA', 'logo' => ''],
            'texts' => ['heroTagline' => 'Default headline'],
            'styles' => [],
            'hero' => ['rotation_seconds' => 5, 'overlay' => 100, 'photos' => []],
            'popups' => [['enabled' => false], ['enabled' => false]],
            'popup_auto' => true,
            'popup_delay' => 0.5,
            'objectives' => [],
            'executive_committee' => [],
            'members' => [],
            'news_events' => [],
            'gallery' => [],
        ];
    }
}
