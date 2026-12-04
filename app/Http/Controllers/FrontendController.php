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

    public static function locationCatalog(): array
    {
        return [
            'habra' => [
                'city' => 'Habra',
                'region' => 'Habra & North 24 Parganas',
                'area_type' => 'City',
                'meta_title' => 'Best Web Development & Website Designing Company in Habra | WebGrid – MS Solutions',
                'meta_description' => 'Looking for the #1 website development company in Habra, North 24 Parganas? WebGrid (MS Solutions) builds custom business websites, nursery e-commerce stores, Google Ads & digital marketing in Habra.',
                'meta_keywords' => 'web development company in habra, website designing company in habra, best website developer habra, ecommerce website habra, nursery website design habra, digital marketing habra, google ads habra, WebGrid Habra, MS Solutions Habra',
                'headline' => 'Best Website Designing & Web Development Company in Habra',
                'intro' => 'WebGrid (MS Solutions) delivers high-speed business websites, online plant nursery & e-commerce stores, Google Ads, SEO, and graphic design tailored for entrepreneurs and growing brands across Habra and North 24 Parganas.',
                'subcopy' => 'From local shops, plant nurseries, clinics, and coaching centers to full-scale e-commerce brands in Habra, we build SEO-ready websites engineered to rank at the top of Google.',
                'nearby_text' => 'We provide direct website consultation and 24/7 WhatsApp support across Habra, Ashoknagar, Gobardanga, Maslandapur, Barasat, Madhyamgram, and all over North 24 Parganas.',
                'faqs' => [
                    ['q' => 'Which is the best web development company in Habra?', 'a' => 'WebGrid (MS Solutions) is a trusted website designing and web development company serving Habra, Ashoknagar, and Barasat with custom business websites, e-commerce stores, digital marketing, and Google Ads.'],
                    ['q' => 'How much does a business or e-commerce website cost in Habra?', 'a' => 'Our affordable website packages in Habra start from ₹5,000 for responsive business sites and scale up for custom Laravel/WordPress e-commerce stores with admin dashboards.'],
                    ['q' => 'Do you create plant nursery e-commerce websites in Habra?', 'a' => 'Yes! We specialize in online plant nursery e-commerce websites with product catalogs, WhatsApp ordering, online payments, and Google SEO.'],
                ],
            ],
            'kolkata' => [
                'city' => 'Kolkata',
                'region' => 'Kolkata & West Bengal',
                'area_type' => 'City',
                'meta_title' => 'Best Web Development & Website Designing Company in Kolkata | WebGrid – MS Solutions',
                'meta_description' => 'WebGrid (MS Solutions) is a leading website designing, web development, e-commerce, digital marketing, Google Ads & graphic design company in Kolkata, West Bengal.',
                'meta_keywords' => 'web development company in kolkata, website designing company in kolkata, best web developer kolkata, ecommerce website development kolkata, digital marketing agency kolkata, google ads agency kolkata, graphic design kolkata, WebGrid Kolkata, MS Solutions Kolkata',
                'headline' => 'Top Website Designing & Web Development Company in Kolkata',
                'intro' => 'Scale your brand with Kolkata’s results-driven digital agency. WebGrid (MS Solutions) crafts lightning-fast business websites, custom e-commerce platforms, Google Ads campaigns, and top-ranking SEO across Salt Lake, New Town, Barasat, and Greater Kolkata.',
                'subcopy' => 'Whether you need a corporate website, interior design showcase, tours & travels booking portal, or multi-category e-commerce store in Kolkata, our engineers deliver pixel-perfect results.',
                'nearby_text' => 'Serving clients across Salt Lake Sector V, New Town, Rajarhat, Dum Dum, Madhyamgram, Barasat, Howrah, Hooghly, South Kolkata, and North Kolkata.',
                'faqs' => [
                    ['q' => 'Why choose WebGrid (MS Solutions) for website development in Kolkata?', 'a' => 'We combine modern Laravel/PHP and responsive UI/UX engineering with built-in Technical SEO, fast loading speeds, custom admin panels, and dedicated Kolkata-based support.'],
                    ['q' => 'Do you offer Google Ads and Digital Marketing in Kolkata?', 'a' => 'Yes, we manage Google Search Ads, Local Business SEO, Facebook & Instagram Ads, and graphic design creatives to generate qualified leads in Kolkata and across India.'],
                ],
            ],
            'barasat' => [
                'city' => 'Barasat',
                'region' => 'Barasat & North 24 Parganas',
                'area_type' => 'City',
                'meta_title' => 'WebGrid – Best Website Designing & Web Development Company in Barasat, Kolkata',
                'meta_description' => 'Top-rated website designing and web development company in Barasat. Custom business sites, e-commerce stores, SEO, Google Ads & graphic design by WebGrid – MS Solutions.',
                'meta_keywords' => 'web development company in barasat, website designing company in barasat, best website developer barasat, digital marketing barasat, ecommerce website barasat, WebGrid Barasat, MS Solutions Barasat',
                'headline' => 'WebGrid – Leading Website Designing & Web Development Company in Barasat',
                'intro' => 'Trusted by businesses across Barasat, Colony More, Champadali, Madhyamgram, and Habra — WebGrid (MS Solutions) builds custom responsive websites, e-commerce stores, and high-converting digital marketing campaigns.',
                'subcopy' => 'Get a mobile-friendly, Google-optimized website with an easy-to-use admin dashboard so you can update logos, contacts, and portfolios anytime.',
                'nearby_text' => 'Direct service coverage across Barasat, Madhyamgram, Hridaypur, Duttapukur, Ashoknagar, Habra, New Barrackpore, and Kolkata.',
                'faqs' => [
                    ['q' => 'Who is the best website designer in Barasat?', 'a' => 'WebGrid (MS Solutions) is a premier website designing and web development company in Barasat offering end-to-end business websites, e-commerce platforms, SEO, and Google Ads.'],
                    ['q' => 'How fast can you launch a website for my Barasat business?', 'a' => 'Standard business websites are delivered within 3 to 7 business days with mobile optimization, WhatsApp lead integration, and Google Search Console setup.'],
                ],
            ],
            'ashoknagar' => [
                'city' => 'Ashoknagar',
                'region' => 'Ashoknagar & North 24 Parganas',
                'area_type' => 'City',
                'meta_title' => 'Best Web Development & Website Designing Company in Ashoknagar | WebGrid – MS Solutions',
                'meta_description' => 'Hire the best website developer in Ashoknagar Kalyangarh. WebGrid (MS Solutions) offers business websites, e-commerce, nursery websites, digital marketing & Google Ads in Ashoknagar.',
                'meta_keywords' => 'web development company in ashoknagar, website designing ashoknagar, website developer ashoknagar kalyangarh, ecommerce website ashoknagar, digital marketing ashoknagar, WebGrid Ashoknagar',
                'headline' => 'Premier Website Designing & Web Development Company in Ashoknagar',
                'intro' => 'Empowering local enterprises, startups, educators, clinics, and online stores across Ashoknagar Kalyangarh with modern websites, e-commerce solutions, SEO, and Google Ads.',
                'subcopy' => 'We build fast, secure, mobile-responsive websites designed to attract local customers searching on Google in Ashoknagar, Habra, and Barasat.',
                'nearby_text' => 'Serving Ashoknagar Kalyangarh, Habra, Guma, Bira, Duttapukur, Barasat, and North 24 Parganas.',
                'faqs' => [
                    ['q' => 'Do you provide website development services in Ashoknagar Kalyangarh?', 'a' => 'Yes, WebGrid (MS Solutions) provides complete website designing, e-commerce store development, graphic design, and digital marketing across Ashoknagar and nearby areas.'],
                    ['q' => 'Will my website appear on Google Search in Ashoknagar?', 'a' => 'Every website we build includes Google Search Console setup, XML sitemap, Schema.org LocalBusiness markup, and mobile-first SEO to help rank locally.'],
                ],
            ],
            'madhyamgram' => [
                'city' => 'Madhyamgram',
                'region' => 'Madhyamgram & North Kolkata',
                'area_type' => 'City',
                'meta_title' => 'Best Web Development & Website Designing Company in Madhyamgram | WebGrid',
                'meta_description' => 'Top web development and website designing company in Madhyamgram, Kolkata. Custom websites, e-commerce stores, app development, Google Ads, SEO & digital marketing by WebGrid.',
                'meta_keywords' => 'web development company in madhyamgram, website designing company in madhyamgram, web developer company near me, digital marketing company near me, app development company madhyamgram, WebGrid Madhyamgram',
                'headline' => 'Best Website Designing & Web Development Company in Madhyamgram',
                'intro' => 'From Madhyamgram Chowmatha and Jessore Road businesses to clinics, real estate agencies, interior studios, and retail shops — WebGrid builds websites, mobile apps, and digital marketing campaigns that convert visitors into WhatsApp & phone inquiries.',
                'subcopy' => 'Full-stack web development, e-commerce storefronts, mobile app development, Google Ads management, and graphic designing backed by responsive local support.',
                'nearby_text' => 'Serving Madhyamgram, Barasat, Birati, New Barrackpore, Sodepur, Airport, Dum Dum, and Kolkata.',
                'faqs' => [
                    ['q' => 'Which is the top website development agency near Madhyamgram?', 'a' => 'WebGrid delivers custom business websites, e-commerce stores, app development, digital marketing, and Google Ads for businesses throughout Madhyamgram and North Kolkata.'],
                    ['q' => 'Can I manage my website content myself?', 'a' => 'Yes! Every dynamic website includes a user-friendly Admin Dashboard where you can upload logos, images, portfolios, and update contact details anytime.'],
                ],
            ],
            'howrah' => [
                'city' => 'Howrah',
                'region' => 'Howrah & Greater Kolkata',
                'area_type' => 'City',
                'meta_title' => 'Best Web Development & Website Development Company in Howrah | Digital Marketing & App Development – WebGrid',
                'meta_description' => 'Searching for the best website development company in Howrah or web developer near Howrah? WebGrid offers custom website design, e-commerce, mobile app development, digital marketing & Google Ads across Howrah.',
                'meta_keywords' => 'web development company in howrah, website development company in howrah, website development company near howrah, best website designing company howrah, digital marketing company near me howrah, app development company howrah, web developer company near me, WebGrid Howrah',
                'headline' => 'Best Website Development & Digital Marketing Company in Howrah',
                'intro' => 'WebGrid is the trusted website development, mobile app development, e-commerce, and digital marketing company serving Howrah, Shibpur, Liluah, Bally, Santragachi, Uluberia, and Bagnan. We build fast, SEO-ready websites engineered to rank at the top of Google.',
                'subcopy' => 'From manufacturing & corporate firms, retail stores, doctors, and clinics to e-commerce brands across Howrah district, we deliver custom web development, Android/iOS apps, Google Ads, and local SEO.',
                'nearby_text' => 'Direct service coverage across Howrah Maidan, Shibpur, Santragachi, Liluah, Belur, Bally, Domjur, Uluberia, Bagnan, and Greater Kolkata.',
                'faqs' => [
                    ['q' => 'Which is the best website development company in Howrah?', 'a' => 'WebGrid is a top-rated website development, app development, and digital marketing company serving all over Howrah with custom business sites, e-commerce stores, SEO, and Google Ads.'],
                    ['q' => 'Do you provide digital marketing and app development near Howrah?', 'a' => 'Yes! We run targeted Google Ads, Facebook/Instagram Ads, Local SEO, and build custom Android & iOS mobile apps for businesses across Howrah and Kolkata.'],
                ],
            ],
            'bagnan' => [
                'city' => 'Bagnan',
                'region' => 'Bagnan & Howrah District, West Bengal',
                'area_type' => 'City',
                'meta_title' => 'Best Web Development & Website Designing Company in Bagnan, Howrah | WebGrid',
                'meta_description' => 'Looking for a trusted website development company in Bagnan or near Bagnan, Howrah? WebGrid builds business websites, e-commerce stores, mobile apps, digital marketing & Google Ads in Bagnan.',
                'meta_keywords' => 'web development company in bagnan, website development company near bagnan, website designing bagnan howrah, digital marketing company near me bagnan, app development company bagnan, best website developer howrah bagnan, WebGrid Bagnan',
                'headline' => 'Best Website Development & Digital Marketing Company in Bagnan',
                'intro' => 'Empowering shops, nurseries, clinics, schools, travel agencies, and entrepreneurs across Bagnan, Uluberia, Amta, and Howrah with modern websites, e-commerce online stores, mobile apps, and Google Ads.',
                'subcopy' => 'Get a mobile-responsive, Google-optimized website with an easy Admin Dashboard, WhatsApp lead capture, and local SEO designed to bring customers from Bagnan, Howrah, and all over West Bengal.',
                'nearby_text' => 'Serving Bagnan, Uluberia, Amta, Shyampur, Kolaghat, Mecheda, Santragachi, Howrah, and Kolkata.',
                'faqs' => [
                    ['q' => 'Who is the best website developer near Bagnan, Howrah?', 'a' => 'WebGrid provides affordable, professional website development, e-commerce stores, mobile app development, and digital marketing across Bagnan and Howrah district.'],
                    ['q' => 'Can my Bagnan business rank at the top of Google Search?', 'a' => 'Yes! Every website includes Google Search Console setup, XML sitemap, Schema.org LocalBusiness markup, and regional West Bengal & Howrah SEO optimization.'],
                ],
            ],
            'murshidabad' => [
                'city' => 'Murshidabad',
                'region' => 'Murshidabad & Berhampore, West Bengal',
                'area_type' => 'AdministrativeArea',
                'meta_title' => 'Best Web Development & Website Designing Company in Murshidabad | WebGrid – MS Solutions',
                'meta_description' => 'Leading website designing & web development company in Murshidabad and Berhampore. Business websites, e-commerce stores, digital marketing, Google Ads & graphic design.',
                'meta_keywords' => 'web development company in murshidabad, website designing company in murshidabad, website developer berhampore murshidabad, ecommerce website murshidabad, digital marketing murshidabad, WebGrid Murshidabad',
                'headline' => 'Top Website Designing & Web Development Company in Murshidabad',
                'intro' => 'Helping silk & textile brands, retail stores, schools, hospitals, travel agencies, and startups across Murshidabad, Berhampore, Jiaganj, Jangipur, and Kandi launch world-class websites and e-commerce platforms.',
                'subcopy' => 'Expand your Murshidabad business across West Bengal and India with fast-loading websites, online payment integration, SEO, and targeted Google & Meta Ads.',
                'nearby_text' => 'Full remote & dedicated WhatsApp support across Berhampore, Murshidabad, Lalbagh, Jangipur, Domkal, Kandi, Beldanga, and Malda.',
                'faqs' => [
                    ['q' => 'Do you build e-commerce and business websites in Murshidabad & Berhampore?', 'a' => 'Yes! WebGrid (MS Solutions) builds custom e-commerce stores, textile/boutique websites, school/college portals, and business websites across Murshidabad and Berhampore.'],
                    ['q' => 'Do you also run Google Ads and Facebook Ads for Murshidabad businesses?', 'a' => 'Yes, our digital marketing team runs localized Google Ads, Facebook/Instagram Ads, and SEO campaigns to drive calls and WhatsApp leads.'],
                ],
            ],
            'west-bengal' => [
                'city' => 'West Bengal',
                'region' => 'All Over West Bengal',
                'area_type' => 'State',
                'meta_title' => 'Best Web Development & Website Designing Company in West Bengal | WebGrid – MS Solutions',
                'meta_description' => 'Top website development, e-commerce store design, digital marketing, Google Ads & graphic designing company serving all over West Bengal — Kolkata, Barasat, Habra, Siliguri, Durgapur & Murshidabad.',
                'meta_keywords' => 'web development company in west bengal, best website designing company west bengal, ecommerce website west bengal, digital marketing agency west bengal, google ads west bengal, graphic design west bengal, WebGrid West Bengal',
                'headline' => 'Best Website Designing & Web Development Company in West Bengal',
                'intro' => 'WebGrid (MS Solutions) serves businesses across every district of West Bengal — from Kolkata, North 24 Parganas (Barasat, Habra, Ashoknagar, Madhyamgram), and Murshidabad to Siliguri, Durgapur, Asansol, Howrah, Hooghly, Nadia, and Bardhaman.',
                'subcopy' => 'Custom-coded Laravel & WordPress websites, Nursery & Retail E-Commerce platforms, Google Ads, SEO, and professional graphic designing under one roof.',
                'nearby_text' => 'Pan-West Bengal service coverage: Kolkata, Habra, Barasat, Ashoknagar, Madhyamgram, Murshidabad, Siliguri, Durgapur, Asansol, Howrah, Kalyani, Malda & Midnapore.',
                'faqs' => [
                    ['q' => 'Which is the best web development company in West Bengal?', 'a' => 'WebGrid (MS Solutions) is a leading West Bengal web development and digital marketing agency delivering custom business sites, e-commerce stores, SEO, and Google Ads across all districts.'],
                    ['q' => 'What types of websites do you develop across West Bengal?', 'a' => 'We build E-Commerce Stores, Plant Nursery Websites, Interior Design Portals, Tours & Travels Booking Sites, Real Estate, Healthcare, NGO, School/College, and Corporate Websites.'],
                ],
            ],
            'tripura' => [
                'city' => 'Tripura',
                'region' => 'Agartala & All Over Tripura',
                'area_type' => 'State',
                'meta_title' => 'Best Web Development & Website Designing Company in Tripura & Agartala | WebGrid – MS Solutions',
                'meta_description' => 'Looking for the best website designing & web development company in Tripura and Agartala? WebGrid (MS Solutions) delivers business websites, e-commerce stores, digital marketing, Google Ads & graphic design all over Tripura.',
                'meta_keywords' => 'web development company in tripura, website designing company in tripura, website developer in agartala, best web development agartala tripura, ecommerce website tripura, digital marketing tripura, google ads agartala, WebGrid Tripura',
                'headline' => 'Best Website Designing & Web Development Company in Tripura & Agartala',
                'intro' => 'WebGrid (MS Solutions) brings world-class website development, e-commerce online stores, Google Ads, SEO, and graphic designing to businesses across Agartala, Udaipur, Dharmanagar, Kailashahar, Ambassa, and all over Tripura.',
                'subcopy' => 'Launch a fast, mobile-first website with built-in WhatsApp inquiry integration, admin dashboard control, and Northeast India SEO optimization.',
                'nearby_text' => 'Serving clients across Agartala, Udaipur, Dharmanagar, Kailashahar, Belonia, Khowai, Ambassa, Teliamura, and every district of Tripura.',
                'faqs' => [
                    ['q' => 'Do you provide website development services in Agartala and all over Tripura?', 'a' => 'Yes! WebGrid (MS Solutions) serves businesses across Agartala and all districts of Tripura with custom websites, e-commerce platforms, digital marketing, and 24/7 support.'],
                    ['q' => 'Can you help my Tripura business rank on Google and run Google Ads?', 'a' => 'Absolutely. We set up Local SEO, Google Business Profile optimization, Google Search Console, and high-converting Google & Meta Ads campaigns for Tripura businesses.'],
                ],
            ],
        ];
    }

    public function locationPage(string $city)
    {
        $allLocations = static::locationCatalog();
        abort_unless(isset($allLocations[$city]), 404);

        $location = $allLocations[$city];
        $slug = $city;
        $services = Service::where('is_active', true)->orderBy('order')->get();
        $portfolios = Portfolio::where('is_featured', true)->orderBy('order', 'asc')->orderBy('id', 'asc')->get();

        return view('pages.location', compact('location', 'slug', 'allLocations', 'services', 'portfolios'));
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

        foreach (array_keys(static::locationCatalog()) as $locSlug) {
            $pages[] = [
                'loc' => $baseUrl . '/web-development-company-in-' . $locSlug,
                'priority' => '0.9',
                'changefreq' => 'weekly',
            ];
        }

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
