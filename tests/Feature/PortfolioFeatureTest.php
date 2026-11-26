<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Message;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\User;
use App\Services\PortfolioContentCache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_database_content(): void
    {
        Setting::factory()->create([
            'hero_heading' => 'A dynamic portfolio',
            'about_content' => 'Building for people.',
        ]);
        Project::factory()->create(['title' => 'Portfolio project']);
        Skill::factory()->create(['name' => 'Laravel', 'category' => 'Backend']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeText('A dynamic portfolio')
            ->assertSeeText('Building for people.')
            ->assertSeeText('Portfolio project')
            ->assertSeeText('Laravel')
            ->assertSee('href="'.asset('assets/itsjoy-icon.png').'"', false)
            ->assertSee('src="'.asset('assets/itsjoy-logo-dark.png').'"', false);
    }

    public function test_cached_projects_use_attribute_arrays_and_restore_model_casts(): void
    {
        config(['cache.default' => 'database']);
        Project::factory()->create([
            'title' => 'Cached portfolio project',
            'tech_stack' => ['Laravel', 'PHP'],
        ]);
        $contentCache = app(PortfolioContentCache::class);

        $projects = $contentCache->projects();
        $version = Cache::get('portfolio:content:version:v5');
        $cachedProjects = Cache::get("portfolio:v5:{$version}:projects");

        $this->assertIsArray($cachedProjects);
        $this->assertSame('Cached portfolio project', $projects->sole()->title);
        $this->assertSame(['Laravel', 'PHP'], $projects->sole()->tech_stack);
    }

    public function test_seeded_portfolio_projects_and_skills_render_in_the_supplied_design(): void
    {
        $this->seed();

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeText('Joy Dey')
            ->assertSeeText('Full Stack Developer')
            ->assertSeeText('Sohojkroy.com')
            ->assertSeeText('Mindchainwallet.com')
            ->assertSeeText('KDBA.com.bd')
            ->assertSeeText('RESTful APIs')
            ->assertSeeText('Bootstrap')
            ->assertSeeText('Live Platforms')
            ->assertSeeText('Backend skills')
            ->assertSeeText('Frontend skills')
            ->assertSeeText('Database skills')
            ->assertSee('href="'.route('blogs.index').'"', false)
            ->assertSeeText('Notes & ideas');

        $this->assertDatabaseHas('settings', [
            'site_title' => 'Joy Dey | Full Stack Developer',
            'hero_heading' => 'Joy Dey',
            'github_url' => 'https://github.com/itsjoy2',
        ]);
        $this->assertDatabaseHas('projects', [
            'title' => 'Sohojkroy.com',
            'title_bn' => 'Sohojkroy.com',
        ]);
        $this->assertDatabaseHas('skills', [
            'name' => 'Bootstrap',
            'name_bn' => 'Bootstrap',
            'category_bn' => 'ফ্রন্টএন্ড',
        ]);
    }

    public function test_homepage_uses_bengali_for_bengali_browsers_and_remembers_language_switches(): void
    {
        $this->seed();

        $this->withHeaders(['Accept-Language' => 'bn-BD,bn;q=0.9,en;q=0.8'])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('lang="bn"', false)
            ->assertSeeText('হ্যালো, আমি')
            ->assertSeeText('জয় দে')
            ->assertSeeText('যেসব প্রযুক্তি নিয়ে কাজ করি')
            ->assertSeeText('Bootstrap')
            ->assertSeeText('ব্যাকএন্ড');

        $this->get(route('home').'?lang=en')->assertRedirect(route('home'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('lang="en"', false)
            ->assertSeeText('What I work with');
    }

    public function test_seeding_fills_missing_profile_content_without_overwriting_custom_settings(): void
    {
        Setting::factory()->create([
            'site_title' => 'My Portfolio',
            'hero_heading' => 'My custom name',
            'hero_role' => null,
        ]);

        $this->seed();

        $this->assertDatabaseHas('settings', [
            'site_title' => 'Joy Dey | Full Stack Developer',
            'hero_heading' => 'My custom name',
            'hero_role' => 'Full Stack Developer',
        ]);
    }

    public function test_contact_form_stores_valid_messages_and_rejects_invalid_email(): void
    {
        $this->from(route('home'))
            ->post(route('contact.store'), [
                'name' => 'Ada Example',
                'email' => 'ada@example.test',
                'subject' => 'Project enquiry',
                'message' => 'Hello from the contact form.',
            ])
            ->assertRedirect(route('home'))
            ->assertSessionHas('contact_success');

        $this->assertDatabaseHas('messages', [
            'email' => 'ada@example.test',
            'subject' => 'Project enquiry',
            'message' => 'Hello from the contact form.',
        ]);

        $this->from(route('home'))
            ->post(route('contact.store'), [
                'name' => 'Ada Example',
                'email' => 'not-an-email',
                'message' => 'This should not be stored.',
            ])
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('messages', ['email' => 'not-an-email']);
    }

    public function test_admin_routes_require_authentication_and_an_admin_role(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));

        $member = User::factory()->create(['is_admin' => false]);

        $this->actingAs($member)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->post(route('admin.login.store'), [
            'email' => $member->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $admin = User::factory()->create(['is_admin' => true]);

        $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('Dashboard');
    }

    public function test_admin_content_forms_expose_bengali_translation_inputs(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('name="hero_heading_bn"', false)
            ->assertSee('name="about_content_bn"', false);

        $this->get(route('admin.projects.create'))
            ->assertOk()
            ->assertSee('name="title_bn"', false)
            ->assertSee('name="description_bn"', false);

        $this->get(route('admin.skills.create'))
            ->assertOk()
            ->assertSee('name="name_bn"', false)
            ->assertSee('name="category_bn"', false);

        $this->get(route('admin.blogs.create'))
            ->assertOk()
            ->assertSee('name="title_bn"', false)
            ->assertSee('name="content_bn"', false)
            ->assertSee('id="blog-editor-bn"', false)
            ->assertSee('id="blog-toolbar-bn"', false);
    }

    public function test_admin_can_create_projects_and_store_safe_thumbnail_uploads(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->post(route('admin.projects.store'), [
                'title' => 'Accessible portfolio',
                'title_bn' => 'সবার জন্য পোর্টফোলিও',
                'description' => 'A responsive portfolio.',
                'description_bn' => 'একটি রেসপনসিভ পোর্টফোলিও।',
                'tech_stack' => 'Laravel, Tailwind CSS, Laravel',
                'github_url' => 'https://github.com/example/portfolio',
                'live_url' => 'https://example.test',
                'thumbnail' => UploadedFile::fake()->image('cover.png'),
            ])
            ->assertRedirect(route('admin.projects.index'));

        $project = Project::query()->firstOrFail();

        $this->assertSame(['Laravel', 'Tailwind CSS'], $project->tech_stack);
        $this->assertSame('সবার জন্য পোর্টফোলিও', $project->title_bn);
        $this->assertNotNull($project->thumbnail);
        Storage::disk('public')->assertExists($project->thumbnail);
    }

    public function test_admin_can_update_and_delete_projects_and_skills(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('projects/old.png', 'old image');
        $admin = User::factory()->create(['is_admin' => true]);
        $project = Project::factory()->create(['thumbnail' => 'projects/old.png']);

        $this->actingAs($admin)
            ->put(route('admin.projects.update', $project), [
                'title' => 'Updated project',
                'description' => 'Updated description',
                'tech_stack' => 'PHP, Laravel',
                'github_url' => 'https://github.com/example/project',
                'live_url' => 'https://example.test',
            ])
            ->assertRedirect(route('admin.projects.index'));

        $this->assertSame('projects/old.png', $project->fresh()->thumbnail);

        $this->delete(route('admin.projects.destroy', $project))
            ->assertRedirect(route('admin.projects.index'));
        $this->assertModelMissing($project);
        Storage::disk('public')->assertMissing('projects/old.png');

        $this->post(route('admin.skills.store'), [
            'name' => 'PHP',
            'category' => 'Backend',
            'description' => 'Server-side development',
            'name_bn' => 'পিএইচপি',
            'icon' => 'php',
        ])->assertRedirect(route('admin.skills.index'));

        $skill = Skill::query()->firstOrFail();

        $this->assertSame('পিএইচপি', $skill->name_bn);

        $this->put(route('admin.skills.update', $skill), [
            'name' => 'PHP 8',
            'category' => 'Backend',
            'description' => 'Modern server-side development',
            'name_bn' => 'পিএইচপি ৮',
            'icon' => 'php',
        ])->assertRedirect(route('admin.skills.index'));

        $this->assertSame('PHP 8', $skill->fresh()->name);
        $this->assertSame('পিএইচপি ৮', $skill->fresh()->name_bn);
        $this->delete(route('admin.skills.destroy', $skill))
            ->assertRedirect(route('admin.skills.index'));
        $this->assertModelMissing($skill);
    }

    public function test_blog_posts_are_sanitized_and_only_published_posts_are_public(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $otherAdmin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->post(route('admin.blogs.store'), [
                'title' => 'Bangla article',
                'title_bn' => 'বাংলা নিবন্ধ',
                'slug' => 'bangla-article',
                'content' => '<h1>বাংলা লেখা</h1><p>Hello <script>alert(1)</script><img src="/storage/blog-content/article.png" class="blog-image-float-left" style="position:fixed" onerror="alert(2)"></p><a href="javascript:alert(3)">unsafe link</a><a href="/storage/blog-files/reference.pdf">PDF</a>',
                'content_bn' => '<h1>বাংলা সংস্করণ</h1><p>স্বাভাবিক বাংলা লেখা</p><script>alert(1)</script>',
                'status' => 'published',
                'user_id' => $otherAdmin->id,
            ])
            ->assertRedirect(route('admin.blogs.index'));

        $blog = Blog::query()->where('slug', 'bangla-article')->firstOrFail();

        $this->assertSame($admin->id, $blog->user_id);
        $this->assertSame('বাংলা নিবন্ধ', $blog->title_bn);
        $this->assertStringContainsString('বাংলা সংস্করণ', $blog->content_bn);
        $this->assertStringNotContainsString('<script', $blog->content_bn);
        $this->assertStringContainsString('বাংলা লেখা', $blog->content);
        $this->assertStringNotContainsString('<script', $blog->content);
        $this->assertStringNotContainsString('onerror', $blog->content);
        $this->assertStringNotContainsString('position:fixed', $blog->content);
        $this->assertStringNotContainsString('javascript:', $blog->content);
        $this->assertStringContainsString('blog-image-float-left', $blog->content);
        $this->assertStringContainsString('href="/storage/blog-files/reference.pdf"', $blog->content);

        $this->get(route('blogs.index'))->assertOk();

        $this->get(route('blogs.show', $blog->slug))
            ->assertOk()
            ->assertSee('বাংলা লেখা')
            ->assertSee('href="'.route('home').'#home"', false)
            ->assertSee('id="custom-cursor-ring"', false)
            ->assertDontSee('<script');

        $this->get(route('blogs.show', $blog->slug).'?lang=bn')
            ->assertRedirect(route('blogs.show', $blog->slug));
        $this->get(route('blogs.show', $blog->slug))
            ->assertOk()
            ->assertSee('বাংলা সংস্করণ')
            ->assertSeeText('বাংলা নিবন্ধ');

        $draft = Blog::factory()->for($admin, 'author')->create([
            'slug' => 'private-draft',
            'status' => 'draft',
        ]);

        $this->get(route('blogs.show', $draft->slug))->assertNotFound();
    }

    public function test_blog_asset_uploads_are_authenticated_and_validate_file_types(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);

        $imageResponse = $this->actingAs($admin)->postJson(route('admin.blog-assets.image'), [
            'file' => UploadedFile::fake()->image('article.png'),
        ]);

        $imageResponse->assertOk();
        $imageUrl = $imageResponse->json('url');
        $this->assertStringStartsWith('/storage/blog-content/', $imageUrl);
        Storage::disk('public')->assertExists(substr($imageUrl, strlen('/storage/')));

        $this->postJson(route('admin.blog-assets.image'), [
            'file' => UploadedFile::fake()->create('not-an-image.txt', 10, 'text/plain'),
        ])->assertUnprocessable();

        $pdfResponse = $this->postJson(route('admin.blog-assets.pdf'), [
            'file' => UploadedFile::fake()->create('reference.pdf', 20, 'application/pdf'),
        ]);
        $pdfResponse->assertOk();
        $pdfUrl = $pdfResponse->json('url');
        $this->assertStringStartsWith('/storage/blog-files/', $pdfUrl);
        Storage::disk('public')->assertExists(substr($pdfUrl, strlen('/storage/')));
    }

    public function test_admin_can_update_and_delete_blog_posts_and_messages(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('blog-thumbnails/old.png', 'old image');
        $admin = User::factory()->create(['is_admin' => true]);
        $blog = Blog::factory()->for($admin, 'author')->create([
            'slug' => 'existing-post',
            'thumbnail' => 'blog-thumbnails/old.png',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.blogs.update', $blog), [
                'title' => 'Updated article',
                'slug' => 'updated-article',
                'content' => '<h2>বাংলা আপডেট</h2><p>Updated copy.</p>',
                'status' => 'draft',
            ])
            ->assertRedirect(route('admin.blogs.index'));

        $this->assertSame('updated-article', $blog->fresh()->slug);
        $this->assertSame('blog-thumbnails/old.png', $blog->fresh()->thumbnail);
        $this->assertStringContainsString('বাংলা আপডেট', $blog->fresh()->content);

        $this->delete(route('admin.blogs.destroy', $blog))
            ->assertRedirect(route('admin.blogs.index'));
        $this->assertModelMissing($blog);
        Storage::disk('public')->assertMissing('blog-thumbnails/old.png');

        $message = Message::factory()->create([
            'name' => '<script>alert(1)</script>',
            'message' => 'Please call me back.',
        ]);

        $this->get(route('admin.messages.show', $message))
            ->assertOk()
            ->assertSeeText('<script>alert(1)</script>')
            ->assertDontSee('<script>alert(1)</script>', false);

        $this->assertTrue($message->fresh()->is_read);

        $this->delete(route('admin.messages.destroy', $message))
            ->assertRedirect(route('admin.messages.index'));
        $this->assertModelMissing($message);
    }

    public function test_site_settings_are_editable_and_update_the_public_homepage(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $settings = Setting::factory()->create();

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'site_title' => 'Ada Builds',
                'meta_description' => 'A portfolio and journal.',
                'hero_kicker' => 'Software developer',
                'hero_heading' => 'Thoughtful software.',
                'hero_heading_bn' => 'ভাবনাপূর্ণ সফটওয়্যার',
                'hero_role' => 'Product engineer',
                'hero_role_bn' => 'প্রোডাক্ট ইঞ্জিনিয়ার',
                'hero_subheading' => 'Building with care.',
                'hero_subheading_bn' => 'যত্ন নিয়ে তৈরি করি।',
                'about_heading' => 'About Ada',
                'about_heading_bn' => 'আডার পরিচিতি',
                'about_content' => 'I make useful things.',
                'about_content_bn' => 'আমি উপকারী জিনিস তৈরি করি।',
                'contact_email' => 'ada@example.test',
                'contact_phone' => '+1 555 0100',
                'contact_location' => 'Dhaka',
                'github_url' => 'https://github.com/ada',
                'linkedin_url' => 'https://linkedin.com/in/ada',
                'facebook_url' => 'https://facebook.com/ada',
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $this->assertSame('Ada Builds', $settings->fresh()->site_title);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeText('Thoughtful software.')
            ->assertSeeText('Product engineer')
            ->assertSeeText('I make useful things.')
            ->assertSee('href="https://facebook.com/ada"', false);

        $this->get(route('home').'?lang=bn')->assertRedirect(route('home'));
        $this->get(route('home'))
            ->assertOk()
            ->assertSeeText('ভাবনাপূর্ণ সফটওয়্যার')
            ->assertSeeText('প্রোডাক্ট ইঞ্জিনিয়ার')
            ->assertSeeText('আমি উপকারী জিনিস তৈরি করি।');
    }

    public function test_admin_can_upload_and_remove_the_public_site_logo(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);
        $settings = Setting::factory()->create([
            'site_title' => 'Joy Portfolio',
            'hero_heading' => 'Joy Portfolio',
        ]);
        $blog = Blog::factory()->for($admin, 'author')->create(['status' => 'published']);

        $this->actingAs($admin)
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('name="logo"', false)
            ->assertSee('name="favicon"', false)
            ->assertSee('src="'.asset('assets/itsjoy-logo-dark.png').'"', false)
            ->assertSee('src="'.asset('assets/itsjoy-icon.png').'"', false);

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'site_title' => 'Joy Portfolio',
                'logo' => UploadedFile::fake()->image('brand-logo.png'),
                'favicon' => UploadedFile::fake()->image('site-icon.png'),
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $uploadedLogoPath = $settings->fresh()->logo_path;
        $uploadedFaviconPath = $settings->fresh()->favicon_path;
        $this->assertNotNull($uploadedLogoPath);
        $this->assertNotNull($uploadedFaviconPath);
        Storage::disk('public')->assertExists($uploadedLogoPath);
        Storage::disk('public')->assertExists($uploadedFaviconPath);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('src="'.asset('storage/'.$uploadedLogoPath).'"', false)
            ->assertSee('href="'.asset('storage/'.$uploadedFaviconPath).'"', false);
        $this->get(route('blogs.show', $blog->slug))
            ->assertOk()
            ->assertSee('src="'.asset('storage/'.$uploadedLogoPath).'"', false)
            ->assertSee('href="'.asset('storage/'.$uploadedFaviconPath).'"', false);

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'site_title' => 'Joy Portfolio',
                'remove_logo' => '1',
                'remove_favicon' => '1',
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $this->assertNull($settings->fresh()->logo_path);
        $this->assertNull($settings->fresh()->favicon_path);
        Storage::disk('public')->assertMissing($uploadedLogoPath);
        Storage::disk('public')->assertMissing($uploadedFaviconPath);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeText('Joy Portfolio.dev')
            ->assertSee('src="'.asset('assets/itsjoy-logo-dark.png').'"', false)
            ->assertSee('href="'.asset('assets/itsjoy-icon.png').'"', false);
    }
}
