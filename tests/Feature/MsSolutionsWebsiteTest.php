<?php

namespace Tests\Feature;

use App\Models\Portfolio;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MsSolutionsWebsiteTest extends TestCase
{
    use DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_load_successfully(): void
    {
        $urls = ['/', '/about', '/services', '/portfolios', '/blog', '/testimonials', '/faq', '/contact'];

        foreach ($urls as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
        }
    }

    public function test_all_25_portfolios_render_grouped_on_home_and_portfolios_pages(): void
    {
        $this->assertEquals(25, Portfolio::count());

        $expectedTitles = [
            'Asha Nursery E-Store',
            'Ugaoo Plant Store',
            'Nurserylive Garden Store',
            'Urvann Online Nursery',
            'Kyari Smart Planters',
            'Pepperfry Furniture Store',
            'Fabindia Organic & Ethnic',
            'Nykaa Beauty & Wellness',
            'Jaypore Artisanal Boutique',
            'CaratLane Fine Jewelry',
            'Kisna Diamond & Jewelry',
            'SPAR India Hypermarket',
            'Practo Doctor Portal',
            'Tata 1mg Medicine Store',
            'Apollo Hospitals Care',
            'Sundarban Safari Tours',
            'Kolkata Fast Travels',
            'Thrillophilia Adventure Tours',
            'HomeLane Modular Interiors',
            'Square Yards Real Estate',
            'Housing Property Portal',
            'Zoho Corporate Suite',
            'Urban Company Services',
            'Smile Foundation India',
            'GiveIndia Foundation',
        ];

        $expectedGroups = [
            'E-Commerce',
            'Medicine & Doctor',
            'Tours & Travels',
            'Real Estate & Interior',
            'Corporate & Business',
            'NGO & Charity',
        ];

        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertDontSee('portfolio-filter-bar', false);
        foreach ($expectedGroups as $group) {
            $homeResponse->assertSee($group);
        }
        foreach ($expectedTitles as $title) {
            $homeResponse->assertSee($title);
        }

        $portfoliosResponse = $this->get('/portfolios');
        $portfoliosResponse->assertStatus(200);
        $portfoliosResponse->assertDontSee('portfolio-filter-bar', false);
        foreach ($expectedTitles as $title) {
            $portfoliosResponse->assertSee($title);
        }
    }

    public function test_contact_form_submission(): void
    {
        $response = $this->postJson('/contact', [
            'name' => 'John Doe',
            'email' => 'johndoe@example.com',
            'phone' => '9876543210',
            'subject' => 'Website Inquiry',
            'website_type' => 'Business Website',
            'budget' => '₹10,000 – ₹25,000',
            'message' => 'Hello, I want to develop a business website with MS Solutions.',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'John Doe',
            'email' => 'johndoe@example.com',
        ]);
    }

    public function test_admin_login_with_default_credentials(): void
    {
        $this->get('/login')->assertStatus(200);

        $loginResponse = $this->post('/login', [
            'login' => 'admin12345',
            'password' => 'admin123',
        ]);

        $loginResponse->assertRedirect('/admin');
        $this->assertAuthenticated();
    }

    public function test_admin_dashboard_and_sections_accessible(): void
    {
        $admin = User::where('username', 'admin12345')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertStatus(200)
            ->assertSee('Welcome, Admin');

        $this->actingAs($admin)
            ->get('/admin/portfolios')
            ->assertStatus(200)
            ->assertSee('All Portfolios');

        $this->actingAs($admin)
            ->get('/admin/sections')
            ->assertStatus(200)
            ->assertSee('Interactive Section-Wise Content Editor');

        $this->actingAs($admin)
            ->get('/admin/settings')
            ->assertStatus(200)
            ->assertSee('Website Logo')
            ->assertSee('Admin Login ID');
    }

    public function test_admin_can_upload_logo_and_update_contact_and_whatsapp(): void
    {
        Storage::fake('public');
        $admin = User::where('username', 'admin12345')->firstOrFail();
        $fakeLogo = UploadedFile::fake()->create('custom-logo.svg', 10, 'image/svg+xml');

        $response = $this->actingAs($admin)->post('/admin/settings', [
            'site_title' => 'MS Solutions Pro',
            'site_tagline' => 'Web & E-Commerce Experts',
            'contact_email' => 'hello@customdomain.com',
            'contact_phone' => '9876543210',
            'whatsapp_number' => '+91 98765 43210',
            'contact_address' => 'Salt Lake, Kolkata',
            'site_logo' => $fakeLogo,
        ]);

        $response->assertRedirect('/admin/settings');

        $storedLogo = SiteSetting::get('site_logo');
        $this->assertNotNull($storedLogo);
        $this->assertStringStartsWith('branding/', $storedLogo);
        Storage::disk('public')->assertExists($storedLogo);

        $this->assertEquals('hello@customdomain.com', SiteSetting::get('contact_email'));
        $this->assertEquals('9876543210', SiteSetting::get('contact_phone'));
        $this->assertEquals('919876543210', SiteSetting::get('whatsapp_number'));

        // Verify updated contact & logo reflect on homepage
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('hello@customdomain.com');
        $home->assertSee('9876543210');
        $home->assertSee('https://wa.me/919876543210');
        $home->assertSee('storage/' . $storedLogo);

        // Verify public storage fallback route serves branding image cleanly
        $this->get('/storage/' . $storedLogo)->assertStatus(200);
    }

    public function test_admin_can_change_username_and_password_from_dashboard(): void
    {
        $admin = User::where('username', 'admin12345')->firstOrFail();

        $response = $this->actingAs($admin)->post('/admin/settings/credentials', [
            'name' => 'Super Admin',
            'username' => 'mynewadmin',
            'email' => 'super@mssolutions.com',
            'new_password' => 'newpass999',
            'new_password_confirmation' => 'newpass999',
        ]);

        $response->assertRedirect('/admin/settings');
        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'username' => 'mynewadmin',
            'email' => 'super@mssolutions.com',
        ]);

        // Logout and confirm old password fails while new credentials succeed
        $this->post('/logout');
        $this->assertGuest();

        $this->post('/login', [
            'login' => 'mynewadmin',
            'password' => 'admin123',
        ])->assertSessionHasErrors('login');

        $this->post('/login', [
            'login' => 'mynewadmin',
            'password' => 'newpass999',
        ])->assertRedirect('/admin');
        $this->assertAuthenticated();
    }

    public function test_portfolio_crud_lifecycle(): void
    {
        $admin = User::where('username', 'admin12345')->firstOrFail();

        $createResponse = $this->actingAs($admin)->post('/admin/portfolios', [
            'title' => 'Test Tech Platform',
            'category' => 'Web App',
            'project_url' => 'https://testplatform.com',
            'description' => 'A custom built web application',
            'order' => 99,
            'is_featured' => 1,
        ]);

        $createResponse->assertRedirect('/admin/portfolios');
        $this->assertDatabaseHas('portfolios', ['title' => 'Test Tech Platform']);

        $portfolio = Portfolio::where('title', 'Test Tech Platform')->firstOrFail();

        $updateResponse = $this->actingAs($admin)->put('/admin/portfolios/' . $portfolio->id, [
            'title' => 'Updated Tech Platform',
            'category' => 'E-Commerce',
            'project_url' => 'https://testplatform.com/updated',
            'description' => 'Updated description',
            'order' => 100,
            'is_featured' => 1,
        ]);

        $updateResponse->assertRedirect('/admin/portfolios');
        $this->assertDatabaseHas('portfolios', ['title' => 'Updated Tech Platform']);

        $deleteResponse = $this->actingAs($admin)->delete('/admin/portfolios/' . $portfolio->id);
        $deleteResponse->assertRedirect('/admin/portfolios');
        $this->assertDatabaseMissing('portfolios', ['id' => $portfolio->id]);
    }

    public function test_google_verification_and_seo_endpoints(): void
    {
        // 1. HTML verification file exists in public/ and route returns exact token
        $this->assertFileExists(public_path('google1d0432d1e258d46e.html'));
        $this->assertEquals(
            'google-site-verification: google1d0432d1e258d46e.html',
            trim(file_get_contents(public_path('google1d0432d1e258d46e.html')))
        );

        $verifyResponse = $this->get('/google1d0432d1e258d46e.html');
        $verifyResponse->assertStatus(200);
        $verifyResponse->assertSee('google-site-verification: google1d0432d1e258d46e.html', false);

        // 2. Meta tag, canonical, OG tags, and JSON-LD schema present on homepage
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('<meta name="google-site-verification" content="FJVsc9VTg91AXjOYW46-8dCCns1ahn6SH4AY4P47Oic" />', false);
        $home->assertSee('rel="canonical"', false);
        $home->assertSee('application/ld+json', false);
        $home->assertSee('ProfessionalService', false);
        $home->assertSee('FAQPage', false);
        $home->assertSee('https://share.google/Bc6DZHncWPwNP9hy8', false);
        $home->assertSee('webgrid-logo.jpg', false);
        $home->assertSee('info@webgrid.store', false);
        $home->assertSee('Official Google Business Profile', false);

        // 3. XML Sitemap returns valid XML with all core URLs
        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertStatus(200);
        $sitemap->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $sitemap->assertSee('<urlset', false);
        $sitemap->assertSee('/services', false);
        $sitemap->assertSee('/portfolios', false);
        $sitemap->assertSee('/contact', false);

        // 4. robots.txt references sitemap
        $this->assertStringContainsString(
            'Sitemap: https://webgrid.store/sitemap.xml',
            file_get_contents(public_path('robots.txt'))
        );

        // 5. All 10 regional Local SEO city landing pages load cleanly and appear in sitemap.xml
        $cities = ['habra', 'kolkata', 'barasat', 'ashoknagar', 'madhyamgram', 'howrah', 'bagnan', 'murshidabad', 'west-bengal', 'tripura'];
        foreach ($cities as $city) {
            $locUrl = '/web-development-company-in-' . $city;
            $sitemap->assertSee($locUrl, false);
            $this->get($locUrl)
                ->assertStatus(200)
                ->assertSee('application/ld+json', false)
                ->assertSee('google-site-verification', false);
        }

        // 6. High-intent near-me, App Development, Howrah & Bagnan keywords appear on homepage
        $home->assertSee('digital marketing company near me', false);
        $home->assertSee('web developer company near me', false);
        $home->assertSee('app development company', false);
        $home->assertSee('web development company in howrah', false);
        $home->assertSee('web development company in bagnan', false);
    }
}
