<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Faq;
use App\Models\PageSection;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin User (Default Username: admin12345, Default Password: admin123 — editable anytime from Admin Dashboard)
        User::updateOrCreate(
            ['username' => 'admin12345'],
            [
                'name' => 'Admin',
                'email' => 'info@webgrid.store',
                'password' => Hash::make('admin123'),
                'is_admin' => true,
            ]
        );

        // 2. Portfolios (25 Curated Websites across E-Commerce, Medicine & Doctor, Tours & Travels, Real Estate & Interior, Corporate & Business, and NGO & Charity)
        $portfolios = [
            // --- E-COMMERCE (12 Websites) ---
            [
                'title' => 'Asha Nursery E-Store',
                'slug' => 'asha-nursery-e-store',
                'category' => 'E-Commerce',
                'image' => 'images/portfolio_asha_nursery.png',
                'project_url' => 'https://ashanursery.com/',
                'description' => 'Online plant nursery and gardening e-commerce storefront.',
                'is_featured' => true,
                'order' => 1,
            ],
            [
                'title' => 'Ugaoo Plant Store',
                'slug' => 'ugaoo-plant-store',
                'category' => 'E-Commerce',
                'image' => 'images/portfolio_ugaoo.jpg',
                'project_url' => 'https://www.ugaoo.com/',
                'description' => 'Indoor plant nursery and ceramic planters e-commerce store.',
                'is_featured' => true,
                'order' => 2,
            ],
            [
                'title' => 'Nurserylive Garden Store',
                'slug' => 'nurserylive-garden-store',
                'category' => 'E-Commerce',
                'image' => 'images/portfolio_nurserylive.jpg',
                'project_url' => 'https://nurserylive.com/',
                'description' => 'Online plant nursery and gardening marketplace.',
                'is_featured' => true,
                'order' => 3,
            ],
            [
                'title' => 'Urvann Online Nursery',
                'slug' => 'urvann-online-nursery',
                'category' => 'E-Commerce',
                'image' => 'images/portfolio_urvann.jpg',
                'project_url' => 'https://www.urvann.com/',
                'description' => 'Fresh hyper-local online plant nursery e-commerce.',
                'is_featured' => true,
                'order' => 4,
            ],
            [
                'title' => 'Kyari Smart Planters',
                'slug' => 'kyari-smart-planters',
                'category' => 'E-Commerce',
                'image' => 'images/portfolio_kyari.jpg',
                'project_url' => 'https://kyari.co/',
                'description' => 'D2C indoor plants and self-watering smart planters store.',
                'is_featured' => true,
                'order' => 5,
            ],
            [
                'title' => 'Pepperfry Furniture Store',
                'slug' => 'pepperfry-furniture-store',
                'category' => 'E-Commerce',
                'image' => 'images/portfolio_pepperfry.jpg',
                'project_url' => 'https://www.pepperfry.com/',
                'description' => 'Online furniture, lighting, and home decor marketplace.',
                'is_featured' => true,
                'order' => 6,
            ],
            [
                'title' => 'Fabindia Organic & Ethnic',
                'slug' => 'fabindia-organic-ethnic',
                'category' => 'E-Commerce',
                'image' => 'images/portfolio_fabindia.jpg',
                'project_url' => 'https://www.fabindia.com/',
                'description' => 'Handcrafted ethnic apparel, organic food, and home store.',
                'is_featured' => true,
                'order' => 7,
            ],
            [
                'title' => 'Nykaa Beauty & Wellness',
                'slug' => 'nykaa-beauty-wellness',
                'category' => 'E-Commerce',
                'image' => 'images/portfolio_nykaa.jpg',
                'project_url' => 'https://www.nykaa.com/',
                'description' => 'Beauty, skincare, and clean cosmetics e-commerce store.',
                'is_featured' => true,
                'order' => 8,
            ],
            [
                'title' => 'Jaypore Artisanal Boutique',
                'slug' => 'jaypore-artisanal-boutique',
                'category' => 'E-Commerce',
                'image' => 'images/portfolio_jaypore.jpg',
                'project_url' => 'https://www.jaypore.com/',
                'description' => 'Curated artisanal jewelry and handcrafted lifestyle store.',
                'is_featured' => true,
                'order' => 9,
            ],
            [
                'title' => 'CaratLane Fine Jewelry',
                'slug' => 'caratlane-fine-jewelry',
                'category' => 'E-Commerce',
                'image' => 'images/portfolio_caratlane.jpg',
                'project_url' => 'https://www.caratlane.com/',
                'description' => 'Digital-first fine gold and diamond jewelry e-commerce.',
                'is_featured' => true,
                'order' => 10,
            ],
            [
                'title' => 'Kisna Diamond & Jewelry',
                'slug' => 'kisna-diamond-jewelry',
                'category' => 'E-Commerce',
                'image' => 'images/portfolio_kisna.png',
                'project_url' => 'https://www.kisna.com/',
                'description' => 'Luxury certified diamond and gold jewelry storefront.',
                'is_featured' => true,
                'order' => 11,
            ],
            [
                'title' => 'SPAR India Hypermarket',
                'slug' => 'spar-india-hypermarket',
                'category' => 'E-Commerce',
                'image' => 'images/portfolio_spar_india.png',
                'project_url' => 'https://www.sparindia.com/',
                'description' => 'Online hypermarket and daily grocery retail platform.',
                'is_featured' => true,
                'order' => 12,
            ],

            // --- MEDICINE & DOCTOR (3 Websites) ---
            [
                'title' => 'Practo Doctor Portal',
                'slug' => 'practo-healthcare-portal',
                'category' => 'Medicine & Doctor',
                'image' => 'images/portfolio_practo.jpg',
                'project_url' => 'https://www.practo.com/',
                'description' => 'Doctor discovery, clinic appointment, and online consultation portal.',
                'is_featured' => true,
                'order' => 13,
            ],
            [
                'title' => 'Tata 1mg Medicine Store',
                'slug' => 'tata-1mg-medicine-store',
                'category' => 'Medicine & Doctor',
                'image' => 'images/portfolio_1mg.png',
                'project_url' => 'https://www.1mg.com/',
                'description' => 'Online pharmacy, prescription medicines, and diagnostic lab booking.',
                'is_featured' => true,
                'order' => 14,
            ],
            [
                'title' => 'Apollo Hospitals Care',
                'slug' => 'apollo-hospitals-care',
                'category' => 'Medicine & Doctor',
                'image' => 'images/portfolio_apollo.png',
                'project_url' => 'https://www.apollohospitals.com/',
                'description' => 'Multi-specialty hospital network and specialist doctor booking portal.',
                'is_featured' => true,
                'order' => 15,
            ],

            // --- TOURS & TRAVELS (3 Websites) ---
            [
                'title' => 'Sundarban Safari Tours',
                'slug' => 'sundarban-safari-tours',
                'category' => 'Tours & Travels',
                'image' => 'images/portfolio_sundarban.png',
                'project_url' => 'https://sundarbansafaritours.com/',
                'description' => 'Wildlife safari and mangrove eco-tourism booking portal.',
                'is_featured' => true,
                'order' => 16,
            ],
            [
                'title' => 'Kolkata Fast Travels',
                'slug' => 'kolkata-fast-travels',
                'category' => 'Tours & Travels',
                'image' => 'images/portfolio_kolkata_travels.png',
                'project_url' => 'https://kolkatafasttravels.com/',
                'description' => 'Cab booking and inter-city tour service website.',
                'is_featured' => true,
                'order' => 17,
            ],
            [
                'title' => 'Thrillophilia Adventure Tours',
                'slug' => 'thrillophilia-adventure-tours',
                'category' => 'Tours & Travels',
                'image' => 'images/portfolio_thrillophilia.jpg',
                'project_url' => 'https://www.thrillophilia.com/',
                'description' => 'Adventure holidays, treks, and curated tour package platform.',
                'is_featured' => true,
                'order' => 18,
            ],

            // --- REAL ESTATE & INTERIOR (3 Websites) ---
            [
                'title' => 'HomeLane Modular Interiors',
                'slug' => 'homelane-modular-interiors',
                'category' => 'Real Estate & Interior',
                'image' => 'images/portfolio_homelane.jpg',
                'project_url' => 'https://www.homelane.com/',
                'description' => 'Modular kitchen, wardrobe, and home interior design platform.',
                'is_featured' => true,
                'order' => 19,
            ],
            [
                'title' => 'Square Yards Real Estate',
                'slug' => 'square-yards-real-estate',
                'category' => 'Real Estate & Interior',
                'image' => 'images/portfolio_squareyards.jpg',
                'project_url' => 'https://www.squareyards.com/',
                'description' => 'Residential and commercial real estate property portal.',
                'is_featured' => true,
                'order' => 20,
            ],
            [
                'title' => 'Housing Property Portal',
                'slug' => 'housing-property-portal',
                'category' => 'Real Estate & Interior',
                'image' => 'images/portfolio_housing.png',
                'project_url' => 'https://housing.com/',
                'description' => 'Verified residential apartments, villas, and property listings.',
                'is_featured' => true,
                'order' => 21,
            ],

            // --- CORPORATE & BUSINESS (2 Websites) ---
            [
                'title' => 'Zoho Corporate Suite',
                'slug' => 'zoho-corporate-suite',
                'category' => 'Corporate & Business',
                'image' => 'images/portfolio_zoho.png',
                'project_url' => 'https://www.zoho.com/',
                'description' => 'Enterprise SaaS cloud platform for CRM, finance, and analytics.',
                'is_featured' => true,
                'order' => 22,
            ],
            [
                'title' => 'Urban Company Services',
                'slug' => 'urban-company-services',
                'category' => 'Corporate & Business',
                'image' => 'images/portfolio_urbancompany.png',
                'project_url' => 'https://www.urbancompany.com/',
                'description' => 'On-demand home and corporate professional services portal.',
                'is_featured' => true,
                'order' => 23,
            ],

            // --- NGO & CHARITY (2 Websites) ---
            [
                'title' => 'Smile Foundation India',
                'slug' => 'smile-foundation-india',
                'category' => 'NGO & Charity',
                'image' => 'images/portfolio_smile_foundation.png',
                'project_url' => 'https://www.smilefoundationindia.org/',
                'description' => 'Social welfare NGO for child education and healthcare outreach.',
                'is_featured' => true,
                'order' => 24,
            ],
            [
                'title' => 'GiveIndia Foundation',
                'slug' => 'giveindia-foundation',
                'category' => 'NGO & Charity',
                'image' => 'images/portfolio_giveindia.png',
                'project_url' => 'https://www.give.do/',
                'description' => 'Transparent charity and nonprofit donation platform.',
                'is_featured' => true,
                'order' => 25,
            ],
        ];

        foreach ($portfolios as $p) {
            Portfolio::updateOrCreate(['slug' => $p['slug']], $p);
        }

        // 3. Page Sections
        $sections = [
            // HOME: Hero
            [
                'page' => 'home',
                'section_key' => 'home_hero',
                'section_name' => 'Hero Banner Section',
                'badge' => 'Your Digital Growth Partner',
                'title' => 'Empowering Businesses with Cutting-Edge Digital Solutions',
                'subtitle' => 'We deliver high-impact web development, custom software solutions, digital marketing, and user-centric designs that scale your business online.',
                'button_text' => 'Get Started Today',
                'button_link' => '/contact',
                'extra_data' => [
                    'whatsapp_btn_text' => 'WhatsApp Us',
                ],
                'order' => 1,
            ],
            // HOME: Portfolio (Immediately after Hero)
            [
                'page' => 'home',
                'section_key' => 'home_portfolio',
                'section_name' => 'Recent Portfolio Showcase',
                'badge' => 'OUR PORTFOLIO',
                'title' => 'Explore Our Live Website Showcase',
                'subtitle' => 'Browse our complete collection of Nursery E-Commerce, Online Stores, Interior Design, Tours & Travels, Real Estate, and Corporate Business websites.',
                'order' => 2,
            ],
            // HOME: 5 Core Feature Blocks
            [
                'page' => 'home',
                'section_key' => 'home_services_5',
                'section_name' => '5 Core Feature Blocks',
                'badge' => 'WHAT WE SPECIALIZE IN',
                'title' => 'Our Core Digital Capabilities',
                'subtitle' => 'Specialized offerings engineered for rapid growth',
                'extra_data' => [
                    'items' => [
                        ['icon' => 'fa fa-cube', 'title' => 'Product Crafting', 'text' => 'Custom product development tailored for your business.'],
                        ['icon' => 'fa fa-bullhorn', 'title' => 'Digital Marketing', 'text' => 'Strategic online marketing to boost engagement and growth.'],
                        ['icon' => 'fa fa-shield-alt', 'title' => 'Security System', 'text' => 'Advanced enterprise web security and protection.'],
                        ['icon' => 'fa fa-paint-brush', 'title' => 'UI/UX Designing', 'text' => 'Intuitive, modern interfaces built for user engagement.'],
                        ['icon' => 'fa fa-chart-line', 'title' => 'Data Analysis', 'text' => 'Actionable business intelligence and performance data.'],
                    ],
                ],
                'order' => 3,
            ],
            // HOME: About Us
            [
                'page' => 'home',
                'section_key' => 'home_about',
                'section_name' => 'Get to Know Us Section',
                'badge' => 'Get to Know Us',
                'title' => 'We Are WebGrid – Build, Innovate & Grow Online',
                'subtitle' => 'WebGrid is a premier website development, e-commerce, digital marketing, Google Ads, and graphic designing company serving Kolkata, Barasat, Habra, Ashoknagar, Madhyamgram, Murshidabad, West Bengal, Tripura & all over India.',
                'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80',
                'button_text' => 'Get in Touch',
                'button_link' => '/contact',
                'extra_data' => [
                    'feature_1_icon' => 'fa fa-chart-pie',
                    'feature_1_title' => 'Leading in Digital Marketing',
                    'feature_1_desc' => 'We apply industry best practices and automated strategies to maximize your ROI.',
                    'feature_2_icon' => 'fa fa-code',
                    'feature_2_title' => 'Expert Development Team',
                    'feature_2_desc' => 'Custom web applications engineered for high performance, security, and scalability.',
                ],
                'order' => 4,
            ],
            // HOME: Tech Tabs
            [
                'page' => 'home',
                'section_key' => 'home_tech_tabs',
                'section_name' => 'Technical Expertise & Tech Stack',
                'badge' => 'TECHNICAL EXPERTISE',
                'title' => 'Our Specialized Expertise & Technology Stack',
                'subtitle' => 'Explore our core service domains and the modern technologies we leverage to drive your digital growth.',
                'order' => 5,
            ],
            // HOME: Contact Section
            [
                'page' => 'home',
                'section_key' => 'home_contact',
                'section_name' => 'Galaxy Card Contact Form',
                'badge' => 'GET IN TOUCH',
                'title' => "Let's Work Together",
                'subtitle' => 'Your message will be sent directly via WhatsApp to our team',
                'order' => 6,
            ],
            // HOME: FAQ
            [
                'page' => 'home',
                'section_key' => 'home_faq',
                'section_name' => 'Home FAQ Section',
                'badge' => 'QUESTIONS & ANSWERS',
                'title' => 'Frequently Asked Questions',
                'subtitle' => 'Everything you need to know about working with MS Solutions',
                'order' => 7,
            ],
            // HOME: Global Serving
            [
                'page' => 'home',
                'section_key' => 'home_global',
                'section_name' => 'Serving Globally Section',
                'title' => 'We Are Serving Globally',
                'subtitle' => 'Delivering robust digital experiences across global markets.',
                'order' => 8,
            ],
            // HOME: Clients
            [
                'page' => 'home',
                'section_key' => 'home_clients',
                'section_name' => 'Client Logos Section',
                'title' => 'Trusted By Leading Companies',
                'extra_data' => [
                    'clients' => ['TechStart', 'DigitalHub', 'GrowthAgency', 'EduTech Pro', 'GlobalConnect'],
                ],
                'order' => 9,
            ],
            // ABOUT PAGE: Hero
            [
                'page' => 'about',
                'section_key' => 'about_hero',
                'section_name' => 'About Page Banner',
                'badge' => 'Who We Are',
                'title' => 'About WebGrid – Web Development Company',
                'subtitle' => 'Build, Innovate & Grow with state-of-the-art website development, digital marketing, Google Ads, and visual design.',
                'order' => 1,
            ],
            // ABOUT PAGE: Mission & Vision
            [
                'page' => 'about',
                'section_key' => 'about_story',
                'section_name' => 'Mission & Vision Story',
                'badge' => 'Our Story & Mission',
                'title' => 'Transforming Ideas into Digital Reality',
                'subtitle' => 'At WebGrid, we craft custom web systems, e-commerce stores, and digital marketing strategies designed to give your enterprise a distinct competitive edge.',
                'extra_data' => [
                    'mission_title' => 'Our Mission',
                    'mission_text' => 'To empower businesses worldwide with responsive, secure, and profit-generating web solutions.',
                    'vision_title' => 'Our Vision',
                    'vision_text' => 'To become the benchmark for quality, innovation, and client satisfaction in digital development.',
                ],
                'order' => 2,
            ],
            // SERVICES PAGE: Hero
            [
                'page' => 'services',
                'section_key' => 'services_hero',
                'section_name' => 'Services Page Banner',
                'badge' => 'What We Offer',
                'title' => 'Our Specialized Services',
                'subtitle' => 'End-to-end digital solutions designed to grow your audience, secure your platforms, and boost revenues.',
                'order' => 1,
            ],
            // PORTFOLIOS PAGE: Hero
            [
                'page' => 'portfolios',
                'section_key' => 'portfolios_hero',
                'section_name' => 'Portfolios Page Banner',
                'badge' => 'Our Work',
                'title' => 'Recent Projects & Portfolios',
                'subtitle' => 'Explore our full catalog of Nursery E-Commerce stores, Online Marketplaces, Interior Design, Tours & Travels, Real Estate, and Corporate Business websites.',
                'order' => 1,
            ],
            // BLOG PAGE: Hero
            [
                'page' => 'blog',
                'section_key' => 'blog_hero',
                'section_name' => 'Blog Page Banner',
                'badge' => 'Our Insights',
                'title' => 'Latest Articles & Digital Growth Insights',
                'subtitle' => 'Industry insights, web technology updates, and digital marketing tutorials from our engineering team.',
                'order' => 1,
            ],
            // TESTIMONIALS PAGE: Hero
            [
                'page' => 'testimonials',
                'section_key' => 'testimonials_hero',
                'section_name' => 'Testimonials Page Banner',
                'badge' => 'Testimonials',
                'title' => 'Client Success Stories',
                'subtitle' => 'See what our global partners and satisfied clients have to say about working with MS Solutions.',
                'order' => 1,
            ],
            // FAQ PAGE: Hero
            [
                'page' => 'faq',
                'section_key' => 'faq_hero',
                'section_name' => 'FAQ Page Banner',
                'badge' => 'Got Questions?',
                'title' => 'Frequently Asked Questions',
                'subtitle' => 'Quick answers to common questions about our custom web design, development, and marketing packages.',
                'order' => 1,
            ],
            // CONTACT PAGE: Hero
            [
                'page' => 'contact',
                'section_key' => 'contact_hero',
                'section_name' => 'Contact Page Banner',
                'badge' => 'Reach Out',
                'title' => 'Contact WebGrid',
                'subtitle' => 'We are available 24/7 to discuss your website development, e-commerce, Google Ads & digital marketing requirements.',
                'order' => 1,
            ],
        ];

        foreach ($sections as $sec) {
            PageSection::updateOrCreate(['section_key' => $sec['section_key']], $sec);
        }

        // 4. Services (quote_link left null so they automatically use the dynamic WhatsApp number from Site Settings)
        $services = [
            [
                'title' => 'Website Development',
                'slug' => 'website-development',
                'icon' => 'fa fa-code',
                'short_description' => 'High-speed, responsive, custom-coded websites built with modern frameworks and robust CMS backend management.',
                'quote_link' => null,
                'order' => 1,
            ],
            [
                'title' => 'Digital Marketing',
                'slug' => 'digital-marketing',
                'icon' => 'fa fa-bullhorn',
                'short_description' => 'Comprehensive marketing strategies including Google Ads, Facebook/Instagram campaigns, and brand growth tactics.',
                'quote_link' => null,
                'order' => 2,
            ],
            [
                'title' => 'UI/UX Designing',
                'slug' => 'ui-ux-designing',
                'icon' => 'fa fa-paint-brush',
                'short_description' => 'User-first interface designs and interactive prototypes that engage visitors and maximize customer retention.',
                'quote_link' => null,
                'order' => 3,
            ],
            [
                'title' => 'SEO Optimization',
                'slug' => 'seo-optimization',
                'icon' => 'fa fa-search',
                'short_description' => 'On-page and technical SEO to boost your organic search ranking on Google, driving qualified customer leads.',
                'quote_link' => null,
                'order' => 4,
            ],
            [
                'title' => 'Security Systems',
                'slug' => 'security-systems',
                'icon' => 'fa fa-shield-alt',
                'short_description' => 'Enterprise security audits, SSL certificate deployment, DDoS shielding, and automated vulnerability scanning.',
                'quote_link' => null,
                'order' => 5,
            ],
            [
                'title' => 'Google Ads & PPC Advertising',
                'slug' => 'google-ads-ppc-advertising',
                'icon' => 'fab fa-google',
                'short_description' => 'High-ROI Google Search Ads, Display Ads, YouTube Ads, and local lead generation campaigns engineered to rank your business at the top.',
                'quote_link' => null,
                'order' => 6,
            ],
            [
                'title' => 'Graphic Designing & Branding',
                'slug' => 'graphic-designing-branding',
                'icon' => 'fa fa-pen-nib',
                'short_description' => 'Creative logo design, social media creatives, ad banners, brochures, and complete visual brand identity packages.',
                'quote_link' => null,
                'order' => 7,
            ],
            [
                'title' => 'Mobile App Development',
                'slug' => 'mobile-app-development',
                'icon' => 'fa fa-mobile-screen-button',
                'short_description' => 'Custom Android & iOS mobile app development for e-commerce, delivery, healthcare, booking, and enterprise businesses.',
                'quote_link' => null,
                'order' => 8,
            ],
            [
                'title' => 'Custom Software Solutions',
                'slug' => 'custom-software-solutions',
                'icon' => 'fa fa-cogs',
                'short_description' => 'Tailored software, CRM/ERP integrations, and API backends built to automate your business operations.',
                'quote_link' => null,
                'order' => 9,
            ],
        ];

        foreach ($services as $srv) {
            Service::updateOrCreate(['slug' => $srv['slug']], $srv);
        }

        // 5. Testimonials
        $testimonials = [
            [
                'client_name' => 'Rajesh Kumar',
                'client_role_company' => 'Founder, TechStart Solutions',
                'review_text' => 'MS Solutions transformed our online presence completely. Their website development team created a stunning, responsive site that perfectly represents our brand. The digital marketing strategies they implemented boosted our leads significantly!',
                'rating' => 5,
                'order' => 1,
            ],
            [
                'client_name' => 'Priya Sharma',
                'client_role_company' => 'CEO, Digital Commerce Hub',
                'review_text' => 'Working with MS Solutions has been an absolute pleasure. Their UI/UX designing expertise is exceptional. Our e-commerce website converts visitors seamlessly, and their technical support is top-notch.',
                'rating' => 5,
                'order' => 2,
            ],
            [
                'client_name' => 'Amit Patel',
                'client_role_company' => 'Director, Growth Marketing Agency',
                'review_text' => "MS Solutions' digital marketing and SEO services were a total game-changer for us. Our organic Google placement doubled within 2 months. Truly dedicated and results-driven!",
                'rating' => 5,
                'order' => 3,
            ],
            [
                'client_name' => 'Sneha Sen',
                'client_role_company' => 'Co-Founder, EduLearn Online',
                'review_text' => 'The entire team at MS Solutions provided unparalleled dedication from wireframes to deployment. The code is fast, clean, and our users love the interface.',
                'rating' => 5,
                'order' => 4,
            ],
        ];

        foreach ($testimonials as $t) {
            Testimonial::updateOrCreate(['client_name' => $t['client_name']], $t);
        }

        // 6. FAQs
        $faqs = [
            [
                'question' => 'What is the difference between web design and development?',
                'answer' => 'Web design focuses on visual layout, typography, graphic aesthetics, and user experience interface, while web development involves writing backend logic, frontend scripts, database schemas, and functionality that power the website.',
                'page_or_category' => 'general',
                'order' => 1,
            ],
            [
                'question' => 'How long does it take to build a complete business website?',
                'answer' => 'A standard business website usually takes 3 to 7 business days, depending on content preparation, customization requirements, and feature scope.',
                'page_or_category' => 'general',
                'order' => 2,
            ],
            [
                'question' => 'Are all websites built by MS Solutions mobile responsive?',
                'answer' => 'Yes! Every website we craft is 100% responsive, optimized for smartphones, tablets, laptops, and desktop computers.',
                'page_or_category' => 'general',
                'order' => 3,
            ],
            [
                'question' => 'Which is the best website development & web developer company near me in Kolkata, Howrah, Bagnan & West Bengal?',
                'answer' => 'WebGrid is a top-rated website development company serving Kolkata, Howrah, Bagnan, Habra, Barasat, Ashoknagar, Madhyamgram, Murshidabad, all over West Bengal, and Tripura with fast, mobile-friendly business websites and e-commerce stores.',
                'page_or_category' => 'general',
                'order' => 4,
            ],
            [
                'question' => 'Are you the best digital marketing company near me for Google Ads, SEO & Social Media?',
                'answer' => 'Yes! WebGrid is a full-service digital marketing company offering Google Ads (PPC), Local SEO, Google Business Profile optimization, Facebook & Instagram Ads, and graphic designing to help businesses rank at the top of Google and generate daily leads.',
                'page_or_category' => 'general',
                'order' => 5,
            ],
            [
                'question' => 'Do you also work as an app development company for Android & iOS mobile apps?',
                'answer' => 'Yes! Alongside custom website development and e-commerce stores, our app development team builds fast, modern Android and iOS mobile applications with integrated admin dashboards.',
                'page_or_category' => 'general',
                'order' => 6,
            ],
            [
                'question' => 'What is a front-end website developer?',
                'answer' => 'A front-end developer builds the visible interface that users interact with directly in web browsers using HTML, CSS, JavaScript, and modern frontend frameworks.',
                'page_or_category' => 'development',
                'order' => 7,
            ],
            [
                'question' => 'What is WordPress website development?',
                'answer' => 'WordPress website development involves customizing themes, plugins, custom post types, and WooCommerce stores to allow non-technical business owners to easily edit website content.',
                'page_or_category' => 'cms',
                'order' => 8,
            ],
        ];

        foreach ($faqs as $f) {
            Faq::updateOrCreate(['question' => $f['question']], $f);
        }

        // 7. Blogs
        $blogs = [
            [
                'title' => 'Social Media Success: Pro Strategies for Businesses',
                'slug' => 'social-media-success-pro-strategies-for-businesses',
                'category' => 'Digital Marketing',
                'excerpt' => 'Learn how targeted ad campaigns and organic branding build consumer trust and high conversions.',
                'content' => 'Building a loyal social following requires consistency, authenticity, and actionable analytics. In this guide, we dive deep into how brand storytelling and hyper-targeted advertising produce maximum ROI for modern brands.',
                'image' => 'https://images.unsplash.com/photo-1611162617474-5b21e879e113?auto=format&fit=crop&w=600&q=80',
                'author' => 'Admin',
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Web Design Essentials for Optimal User Experience',
                'slug' => 'web-design-essentials-for-optimal-user-experience',
                'category' => 'Web Design',
                'excerpt' => 'Key visual design, typography, spacing, and micro-interactions that elevate your brand online.',
                'content' => 'Modern users form an opinion of your business in less than 50 milliseconds. Discover the visual hierarchy, color psychology, and mobile-friendly standards that transform casual visitors into paying customers.',
                'image' => 'https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&w=600&q=80',
                'author' => 'Admin',
                'published_at' => now()->subDays(10),
            ],
            [
                'title' => 'Digital Branding Mastery: Your Ultimate Guide',
                'slug' => 'digital-branding-mastery-your-ultimate-guide',
                'category' => 'SEO & Growth',
                'excerpt' => 'Discover step-by-step techniques to improve domain authority, page speed, and organic rank.',
                'content' => 'Search engines prioritize user experience, speed, and topical relevance. Here are the actionable on-page SEO strategies and performance optimizations we implement on every website project.',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=600&q=80',
                'author' => 'Admin',
                'published_at' => now()->subDays(15),
            ],
        ];

        foreach ($blogs as $b) {
            Blog::updateOrCreate(['slug' => $b['slug']], $b);
        }

        // 8. Site Settings
        $settings = [
            'site_title' => 'WebGrid',
            'site_tagline' => 'Build • Innovate • Grow – Web Development Company',
            'contact_email' => 'info@webgrid.store',
            'contact_phone' => '9382559266',
            'contact_address' => 'Barasat & Kolkata, West Bengal, India',
            'whatsapp_number' => '919382559266',
            'facebook_url' => 'https://facebook.com',
            'twitter_url' => 'https://twitter.com',
            'instagram_url' => 'https://instagram.com',
            'linkedin_url' => 'https://linkedin.com',
            'google_business_url' => 'https://share.google/Bc6DZHncWPwNP9hy8',
            'footer_about' => 'WebGrid is a trusted web development & digital marketing company offering custom websites, e-commerce & nursery stores, Google Ads, graphic designing, UI/UX design, and SEO services across Kolkata, Barasat, Habra, West Bengal, Tripura & India.',
            'copyright_text' => '© 2026 WebGrid – Web Development Company. All Rights Reserved.',
        ];

        foreach ($settings as $key => $val) {
            SiteSetting::set($key, $val);
        }
    }
}
