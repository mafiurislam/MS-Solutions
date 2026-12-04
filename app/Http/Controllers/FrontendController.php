<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\PageSection;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FrontendController extends Controller
{
    public function home()
    {
        $sections = PageSection::where('page', 'home')->where('is_active', true)->get()->keyBy('section_key');
        // Show ALL featured portfolios one after another on the home page (no take(6) limit)
        $portfolios = Portfolio::where('is_featured', true)
            ->orderBy('order', 'asc')
            ->orderBy('id', 'asc')
            ->get();
        $services = Service::where('is_active', true)->orderBy('order')->get();
        $faqs = Faq::where('is_active', true)->where('page_or_category', 'general')->orderBy('order')->get();

        return view('pages.home', compact('sections', 'portfolios', 'services', 'faqs'));
    }

    public function about()
    {
        $sections = PageSection::where('page', 'about')->where('is_active', true)->get()->keyBy('section_key');
        $testimonials = Testimonial::where('is_active', true)->orderBy('order')->take(4)->get();

        return view('pages.about', compact('sections', 'testimonials'));
    }

    public function services()
    {
        $sections = PageSection::where('page', 'services')->where('is_active', true)->get()->keyBy('section_key');
        $services = Service::where('is_active', true)->orderBy('order')->get();

        return view('pages.services', compact('sections', 'services'));
    }

    public function portfolios()
    {
        $sections = PageSection::where('page', 'portfolios')->where('is_active', true)->get()->keyBy('section_key');
        $portfolios = Portfolio::orderBy('order', 'asc')->orderBy('id', 'asc')->get();

        return view('pages.portfolios', compact('sections', 'portfolios'));
    }

    public function blog()
    {
        $sections = PageSection::where('page', 'blog')->where('is_active', true)->get()->keyBy('section_key');
        $blogs = Blog::where('is_active', true)->orderBy('published_at', 'desc')->get();

        return view('pages.blog', compact('sections', 'blogs'));
    }

    public function testimonials()
    {
        $sections = PageSection::where('page', 'testimonials')->where('is_active', true)->get()->keyBy('section_key');
        $testimonials = Testimonial::where('is_active', true)->orderBy('order')->get();

        return view('pages.testimonials', compact('sections', 'testimonials'));
    }

    public function faq()
    {
        $sections = PageSection::where('page', 'faq')->where('is_active', true)->get()->keyBy('section_key');
        $faqs = Faq::where('is_active', true)->orderBy('order')->get();

        return view('pages.faq', compact('sections', 'faqs'));
    }

    public function contact()
    {
        $sections = PageSection::where('page', 'contact')->where('is_active', true)->get()->keyBy('section_key');

        return view('pages.contact', compact('sections'));
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:30',
            'subject' => 'nullable|string|max:150',
            'website_type' => 'nullable|string|max:100',
            'budget' => 'nullable|string|max:100',
            'message' => 'required|string|max:2000',
        ]);

        $message = ContactMessage::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you! Your message has been received.',
                'data' => $message,
            ]);
        }

        return back()->with('success', 'Thank you! Your message has been received.');
    }

    public function storageFile(string $folder, string $filename)
    {
        $allowedFolders = ['portfolios', 'branding', 'blogs', 'sections'];
        abort_unless(in_array($folder, $allowedFolders, true), 404);

        $safeName = basename($filename);
        $path = $folder . '/' . $safeName;
        abort_unless(Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->response($path, $safeName, [
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    public function storagePortfolio(string $filename)
    {
        return $this->storageFile('portfolios', $filename);
    }

    public function googleVerification()
    {
        return response('google-site-verification: google1d0432d1e258d46e.html', 200)
            ->header('Content-Type', 'text/html; charset=UTF-8');
    }

    public function sitemap()
    {
        $baseUrl = request()->getSchemeAndHttpHost();
        if (str_contains($baseUrl, 'localhost') || str_contains($baseUrl, '127.0.0.1')) {
            $configured = rtrim((string) config('app.url'), '/');
            if ($configured && ! str_contains($configured, 'localhost') && ! str_contains($configured, '127.0.0.1')) {
                $baseUrl = $configured;
            }
        }
        $baseUrl = rtrim($baseUrl, '/');
        $today = now()->toAtomString();

        $pages = [
            ['loc' => $baseUrl . '/', 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => $baseUrl . '/services', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => $baseUrl . '/portfolios', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => $baseUrl . '/about', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => $baseUrl . '/blog', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => $baseUrl . '/testimonials', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => $baseUrl . '/faq', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => $baseUrl . '/contact', 'priority' => '0.9', 'changefreq' => 'monthly'],
        ];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($pages as $page) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . e($page['loc']) . "</loc>\n";
            $xml .= '    <lastmod>' . $today . "</lastmod>\n";
            $xml .= '    <changefreq>' . $page['changefreq'] . "</changefreq>\n";
            $xml .= '    <priority>' . $page['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
