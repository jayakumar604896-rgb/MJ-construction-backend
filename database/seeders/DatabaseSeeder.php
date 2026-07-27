<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Models\CompanySetting;
use App\Models\HeroSlider;
use App\Models\AboutSection;
use App\Models\Service;
use App\Models\Package;
use App\Models\GalleryItem;
use App\Models\Testimonial;
use App\Models\Brand;
use App\Models\Faq;
use App\Models\ProcessStep;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles & Permissions Setup
        $permissions = [
            'manage_settings' => 'Manage Site & Company Settings',
            'manage_services' => 'Manage Services & Details',
            'manage_packages' => 'Manage Pricing Packages',
            'manage_gallery' => 'Manage Gallery & Portfolio',
            'manage_testimonials' => 'Manage Testimonials',
            'manage_faqs' => 'Manage FAQ Items',
            'view_enquiries' => 'View & Handle Contact Enquiries',
            'manage_users' => 'Manage Admin Users & Roles',
        ];

        $permissionInstances = [];
        foreach ($permissions as $permName => $permDesc) {
            $permissionInstances[$permName] = Permission::firstOrCreate([
                'name' => $permName,
                'guard_name' => 'web',
                'group_name' => 'CMS Management',
            ]);
        }

        $adminRole = Role::firstOrCreate([
            'name' => 'Super Admin',
            'description' => 'Full administrative access to all modules and system settings',
        ]);
        $adminRole->permissions()->sync(collect($permissionInstances)->pluck('id'));

        $editorRole = Role::firstOrCreate([
            'name' => 'Content Editor',
            'description' => 'Can edit content, services, packages, and gallery',
        ]);
        $editorRole->permissions()->sync([
            $permissionInstances['manage_services']->id,
            $permissionInstances['manage_packages']->id,
            $permissionInstances['manage_gallery']->id,
            $permissionInstances['manage_testimonials']->id,
            $permissionInstances['manage_faqs']->id,
            $permissionInstances['view_enquiries']->id,
        ]);

        // Create Admin User
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@mjconstruction.com'],
            [
                'name' => 'MJ Admin',
                'password' => Hash::make('password'),
            ]
        );
        $adminUser->roles()->sync([$adminRole->id]);

        // 2. Company Settings
        CompanySetting::firstOrCreate(
            ['id' => 1],
            [
                'site_name' => 'MJ Construction',
                'tagline' => 'Building Dreams with Engineering Precision & Trust',
                'logo' => '/assets/logo.png',
                'phone' => '+91 98765 43210',
                'email' => 'info@mjconstruction.com',
                'address' => '123 Engineering Highway, Construction Plaza, Tech Corridor, India',
                'whatsapp_number' => '+919876543210',
                'google_maps_url' => 'https://maps.google.com',
                'social_links' => [
                    'facebook' => 'https://facebook.com',
                    'instagram' => 'https://instagram.com',
                    'linkedin' => 'https://linkedin.com',
                    'youtube' => 'https://youtube.com',
                ],
                'working_hours' => 'Mon - Sat: 9:00 AM - 7:00 PM',
                'about_footer' => 'MJ Construction is a premier turnkey building contractor delivering high-quality residential, commercial, and interior renovation projects with lifetime guarantees.',
            ]
        );

        // 3. Hero Sliders
        HeroSlider::truncate();
        HeroSlider::create([
            'title' => 'Building Tomorrow with Structural Precision',
            'subtitle' => 'Turnkey Residential, Commercial & Architectural Construction Services Built to Last Generations.',
            'cta_text' => 'Explore Packages',
            'cta_url' => '/packages',
            'image' => '/assets/hero1.jpg',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        HeroSlider::create([
            'title' => 'Luxury Villa & Custom Home Construction',
            'subtitle' => '100% Vastu Compliant Designs, Grade 53 Cement & 10-Year Guarantee on Structural Engineering.',
            'cta_text' => 'Get Free Estimate',
            'cta_url' => '/contact',
            'image' => '/assets/hero2.jpg',
            'sort_order' => 2,
            'is_active' => true,
        ]);
        HeroSlider::create([
            'title' => 'High-End Commercial & Interior Remodeling',
            'subtitle' => 'Modern corporate office fitouts, acrylic modular kitchens, and premium plaster finishes.',
            'cta_text' => 'View Services',
            'cta_url' => '/services',
            'image' => '/assets/hero3.jpg',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        // 4. About Section
        AboutSection::firstOrCreate(
            ['id' => 1],
            [
                'title' => 'Leading Turnkey Construction & Civil Engineering Firm',
                'subtitle' => 'Uncompromising Quality & Transparency in Every Square Foot',
                'main_description' => 'MJ Construction is one of the region’s most trusted turnkey building construction companies. With over 15 years of industry excellence, we specialize in high-end residential villas, multi-story commercial complexes, and bespoke interior renovations.',
                'secondary_description' => 'We combine cutting-edge structural engineering software, IS-code compliant materials, and experienced site engineers to ensure total peace of mind for property owners.',
                'years_experience' => 15,
                'completed_projects' => 250,
                'happy_clients' => 300,
                'expert_workers' => 80,
                'mission' => 'To deliver top-tier architectural design and structural craftsmanship on schedule with zero cost overruns.',
                'vision' => 'To become the gold standard in sustainable, tech-enabled building construction across South India.',
                'image_1' => '/assets/about1.jpg',
                'image_2' => '/assets/about2.jpg',
            ]
        );

        // 5. Services
        Service::truncate();
        Service::create([
            'slug' => 'building-construction',
            'title' => 'Building Construction',
            'category' => 'Turnkey Construction',
            'short_desc' => 'End-to-end structural construction for commercial towers, corporate offices, and multi-story apartments using Grade 53 cement and TMT steel.',
            'full_desc' => 'MJ Construction delivers world-class structural building construction tailored for residential complexes, IT parks, retail commercial buildings, and industrial facilities. Our team of certified structural engineers and project managers ensure strict compliance with IS codes, soil quality tests, seismic safety design, and precision concrete pouring.',
            'hero_image' => '/assets/gallery_com_1.png',
            'image' => '/assets/gallery_com_1.png',
            'features' => [
                'Seismic Zone III compliant RCC framed structures',
                'High-grade M25/M30 ready-mix concrete pouring',
                'Advanced waterproofing for foundations and basements',
                'Rigorous on-site material testing & quality control',
                'Dedicated project manager & real-time WhatsApp updates',
                '10-Year Structural Guarantee certificate',
            ],
            'specifications' => [
                ['label' => 'Concrete Grade', 'value' => 'M20 / M25 Ready-Mix Concrete'],
                ['label' => 'Steel Reinforcement', 'value' => 'Fe550D TMT Steel (Tata / JSW)'],
                ['label' => 'Masonry Walls', 'value' => '3-inch / 9-inch AAC Blocks or Clay Red Bricks'],
                ['label' => 'Floor-to-Ceiling Height', 'value' => '10 feet to 12 feet standard'],
            ],
            'deliverables' => [
                'Complete Architectural & Structural Blueprints',
                'Soil Testing Report & Government Approval Support',
                'Turnkey Skeleton Structural Frame & Masonry Brickwork',
                'Internal & External Double-Coat Sand-Face Plastering',
            ],
            'est_timeline' => '8 - 14 Months',
            'cost_per_sqft_range' => '₹1,750 - ₹2,450 / sq.ft',
            'faqs' => [
                [
                    'question' => 'Do you assist with government sanction plans and BBMP/CMDA approvals?',
                    'answer' => 'Yes! We handle full approval documentation, architectural blueprint signing by licensed engineers, and local municipality submissions.'
                ]
            ],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Service::create([
            'slug' => 'residential-development',
            'title' => 'Residential Development',
            'category' => 'Villas & Row Houses',
            'short_desc' => 'Crafting dream homes, modern independent villas, and luxury row houses engineered for lifetime durability and elegant aesthetic appeal.',
            'full_desc' => 'Transforming land into architectural masterpieces, our residential development service encompasses modern single-family homes, duplex villas, and premium gated communities. We blend functional spatial planning, natural lighting, Vastu compliance, and eco-friendly rainwater harvesting systems.',
            'hero_image' => '/assets/gallery_res_1.png',
            'image' => '/assets/gallery_res_1.png',
            'features' => [
                '100% Vastu-compliant architectural planning',
                'Custom floor plans tailored to family lifestyles',
                'Premium double-charged vitrified or marble tile flooring',
                'Weather-resistant exterior acrylic paint finishes',
            ],
            'specifications' => [
                ['label' => 'Ceiling Height', 'value' => '10.5 feet clear height'],
                ['label' => 'Main Doors', 'value' => 'First-quality Teak Wood Frame & Carved Shutter'],
            ],
            'deliverables' => [
                '3D Exterior Front Elevation Renderings',
                'Customized Room Layout & Interior Spatial Blueprint',
                'Move-in Ready Villa Handover with Deep Cleaning',
            ],
            'est_timeline' => '6 - 12 Months',
            'cost_per_sqft_range' => '₹1,650 - ₹2,850 / sq.ft',
            'faqs' => [
                [
                    'question' => 'Can I customize the floor plan and finishing materials?',
                    'answer' => 'Absolutely. We offer complete custom options for tiles, sanitaryware, doors, paint shades, and layout configurations.'
                ]
            ],
            'sort_order' => 2,
            'is_active' => true,
        ]);

        // 6. Packages
        Package::truncate();
        Package::create([
            'slug' => 'basic-construction-package',
            'name' => 'Basic Package',
            'badge' => 'Budget Friendly',
            'tagline' => 'Essential structural quality and neat finish for smart home builders.',
            'description' => 'Ideal for rental properties and cost-conscious single family homes built with durable grade materials.',
            'price_per_sqft' => '₹1,699',
            'recommended_for' => 'Single Floor Homes & Rental Apartments',
            'is_popular' => false,
            'features' => [
                ['text' => 'Architectural Design & 2D Floor Plan', 'included' => true],
                ['text' => 'Steel: Fe500 Grade TMT Steel (Kamdhenu / Meenakshi)', 'included' => true],
                ['text' => 'Cement: UltraTech / Dalmia 53 Grade', 'included' => true],
                ['text' => 'Bricks: Quality Red Clay Bricks or AAC Blocks', 'included' => true],
                ['text' => 'Flooring: Vitrified Tiles up to ₹50/sq.ft', 'included' => true],
                ['text' => '3D Front Elevation Render', 'included' => false],
            ],
            'detailed_specs' => [
                'Structure' => ['M20 Grade Concrete', 'Fe500 Grade Steel', '9-inch Outer Brickwork'],
                'Plumbing & Electrical' => ['Supreme/Finolex CPVC Pipes', 'Anchor Modular Switches', 'Standard Sanitaryware'],
            ],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Package::create([
            'slug' => 'standard-construction-package',
            'name' => 'Standard Package',
            'badge' => 'Most Popular',
            'tagline' => 'The perfect balance of premium aesthetics, durability and brand-name fittings.',
            'description' => 'Our flagship turnkey construction package designed for modern independent family villas.',
            'price_per_sqft' => '₹1,999',
            'recommended_for' => 'Duplex Villas & Modern Family Residences',
            'is_popular' => true,
            'features' => [
                ['text' => 'Architectural Design & 3D Front Elevation', 'included' => true],
                ['text' => 'Steel: Tata Tiscon / JSW Neosteel Fe550D', 'included' => true],
                ['text' => 'Cement: UltraTech / Coromandel 53 Grade', 'included' => true],
                ['text' => 'Flooring: Double Charged Vitrified Tiles up to ₹80/sq.ft', 'included' => true],
                ['text' => 'Sanitaryware: Jaquar / Parryware EWCs & C.P. Fittings', 'included' => true],
                ['text' => '10-Year Structural Guarantee Certificate', 'included' => true],
            ],
            'detailed_specs' => [
                'Structure' => ['M25 Grade Ready-Mix Concrete', 'Tata Fe550D Steel', 'Teak Wood Main Door Frame'],
                'Finishes' => ['Asian Apex Exterior Emulsion', 'Asian Royal Interior Emulsion', 'Granite Kitchen Countertop'],
            ],
            'sort_order' => 2,
            'is_active' => true,
        ]);

        // 7. Gallery Items
        GalleryItem::truncate();
        GalleryItem::create([
            'title' => 'Modern Luxury Duplex Villa',
            'category' => 'residential',
            'image' => '/assets/gallery_res_1.png',
            'client_name' => 'Dr. R. Sharma',
            'location' => 'Green Valley Enclave',
            'project_year' => '2025',
            'description' => '3,400 sq.ft contemporary duplex villa featuring double-height ceiling and teak finishes.',
            'sort_order' => 1,
        ]);
        GalleryItem::create([
            'title' => 'Commercial IT Office Park Complex',
            'category' => 'commercial',
            'image' => '/assets/gallery_com_1.png',
            'client_name' => 'Apex Tech Parks Ltd',
            'location' => 'Cyber City',
            'project_year' => '2024',
            'description' => 'Multi-story corporate glass-facade building engineered with M30 RCC structure.',
            'sort_order' => 2,
        ]);

        // 8. Testimonials
        Testimonial::truncate();
        Testimonial::create([
            'client_name' => 'K. Rajesh & Family',
            'designation_location' => 'Villa Owner, Phase 2',
            'rating' => 5,
            'comment' => 'MJ Construction completed our 3,200 sq.ft dream villa strictly within schedule. The transparency in material grade and daily updates on WhatsApp gave us immense peace of mind.',
            'avatar' => '/assets/avatar1.jpg',
            'project_type' => 'Residential Construction',
            'is_active' => true,
        ]);
        Testimonial::create([
            'client_name' => 'S. Meenakshi',
            'designation_location' => 'Interior Remodel Client',
            'rating' => 5,
            'comment' => 'From 3D elevations to acrylic modular kitchen fitouts, MJ Construction delivered exceptional craftsmanship. Highly recommended for turnkey home building!',
            'avatar' => '/assets/avatar2.jpg',
            'project_type' => 'Interior Renovation',
            'is_active' => true,
        ]);

        // 9. Brands
        Brand::truncate();
        $brandList = [
            ['name' => 'UltraTech Cement', 'logo' => '/assets/brand_ultratech.png'],
            ['name' => 'Tata Tiscon', 'logo' => '/assets/brand_tata.png'],
            ['name' => 'JSW Steel', 'logo' => '/assets/brand_jsw.png'],
            ['name' => 'Asian Paints', 'logo' => '/assets/brand_asian.png'],
            ['name' => 'Jaquar Fittings', 'logo' => '/assets/brand_jaquar.png'],
            ['name' => 'Legrand Electricals', 'logo' => '/assets/brand_legrand.png'],
        ];
        foreach ($brandList as $idx => $b) {
            Brand::create([
                'name' => $b['name'],
                'logo' => $b['logo'],
                'sort_order' => $idx + 1,
            ]);
        }

        // 10. FAQs
        Faq::truncate();
        Faq::create([
            'question' => 'What is the cost per square foot for residential house construction?',
            'answer' => 'Our turnkey house construction packages range from ₹1,699/sq.ft for Basic package to ₹2,499/sq.ft for Luxury packages, including material, labor, architectural drawings, and supervision.',
            'category' => 'Pricing & Estimates',
            'sort_order' => 1,
        ]);
        Faq::create([
            'question' => 'How do you guarantee material quality during construction?',
            'answer' => 'We test cement and steel batches at certified laboratories and provide full invoice copies of Tata Tiscon/JSW steel and UltraTech cement directly to property owners.',
            'category' => 'Quality Control',
            'sort_order' => 2,
        ]);

        // 11. Process Steps
        ProcessStep::truncate();
        $steps = [
            ['step_number' => 1, 'title' => 'Consultation & Site Visit', 'description' => 'We visit your plot, conduct soil evaluation, assess site dimensions, and understand your requirements.', 'icon' => 'FaMapMarkerAlt'],
            ['step_number' => 2, 'title' => '3D Architecture & Cost Plan', 'description' => 'Our engineering team creates 2D floor plans, 3D front elevations, and itemized transparent cost estimates.', 'icon' => 'FaDraftingCompass'],
            ['step_number' => 3, 'title' => 'Turnkey Execution', 'description' => 'Full structural brickwork, concrete pouring, electrical/plumbing, and finishing under expert site supervision.', 'icon' => 'FaHardHat'],
            ['step_number' => 4, 'title' => 'Handover & Warranty', 'description' => 'Thorough final inspection, deep cleaning, key handover, and issuance of 10-Year Structural Warranty certificate.', 'icon' => 'FaKey'],
        ];
        foreach ($steps as $st) {
            ProcessStep::create($st);
        }

        // 12. Social Media Links
        \App\Models\SocialLink::truncate();
        $socials = [
            ['platform' => 'Facebook', 'url' => 'https://facebook.com', 'icon' => 'fa-brands fa-facebook', 'sort_order' => 1],
            ['platform' => 'Instagram', 'url' => 'https://instagram.com', 'icon' => 'fa-brands fa-instagram', 'sort_order' => 2],
            ['platform' => 'LinkedIn', 'url' => 'https://linkedin.com', 'icon' => 'fa-brands fa-linkedin', 'sort_order' => 3],
            ['platform' => 'YouTube', 'url' => 'https://youtube.com', 'icon' => 'fa-brands fa-youtube', 'sort_order' => 4],
            ['platform' => 'WhatsApp', 'url' => 'https://wa.me/919876543210', 'icon' => 'fa-brands fa-whatsapp', 'sort_order' => 5],
        ];
        foreach ($socials as $soc) {
            \App\Models\SocialLink::create($soc);
        }
    }
}
