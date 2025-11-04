<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\navigation;
use App\Models\portfolio;
use App\Models\tradeshow;
use App\Models\majorcitymodel;
use App\Models\rentalexhibition;
use App\Models\blog;
use DB;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        try {
            $payload = Cache::remember('home_page_data_v3', 1800, function () {
                // Get main navigation menu
                $mainmenu = navigation::where([
                    ['parent', '0'], 
                    ['status', '1'], 
                    ['menu_type', 'header']
                ])->orderby('id', 'ASC')->get();

                // Get submenu data
                $submenu = DB::table('navigations as n1') 
                    ->Join('navigations as n2','n1.id', '=', 'n2.parent')
                    ->where([
                        ['n1.menu_type','=','header'],
                        ['n1.status','=','1']
                    ])
                    ->get();

                // Get portfolio/recent work images
                $portfolio = portfolio::where('status', '1')
                    ->orderby('sequence', 'ASC')
                    ->limit(9)
                    ->get();

                // Get major cities
                $majorCities = majorcitymodel::where('status', '1')
                    ->orderby('id', 'ASC')
                    ->limit(12)
                    ->get();

                // Get rental exhibitions
                $rentalExhibitions = rentalexhibition::where('status', '1')
                    ->orderby('id', 'ASC')
                    ->limit(10)
                    ->get();

                // Get recent blog posts
                $recentBlogs = blog::where('status', '1')
                    ->orderby('id', 'DESC')
                    ->limit(6)
                    ->get();

                // Get upcoming trade shows
                $upcomingTradeShows = tradeshow::where('status', '1')
                    ->orderby('id', 'DESC')
                    ->limit(6)
                    ->get();

                // Home page content sections
                $homeContent = [
                'hero' => [
                    'title' => 'Trade Show Exhibit Booth Design, Build, Deliver',
                    'subtitle' => 'Your one-stop solution provider for custom trade show exhibit booth, trade show booth rentals, double-deck exhibits, and country pavilions — all with full services.',
                    'description' => 'Triumfo Inc. plans, designs, builds, and manages trade show exhibit booths across the United States. From compact setups to large-scale exhibits, we offer end-to-end solutions including trade show booth rental and custom trade show exhibits. Let us help your brand stand out on the show floor — contact us today for unmatched quality and service.',
                    'stats' => [
                        ['icon' => 'industry.webp', 'text' => '25+ Years in Industry'],
                        ['icon' => 'projects.webp', 'text' => '20800+ Projects'],
                        ['icon' => 'clients.webp', 'text' => '4650+ Happy Clients'],
                        ['icon' => 'support.webp', 'text' => '24/7 Support'],
                        ['icon' => 'continent.webp', 'text' => 'Worldwide']
                    ]
                ],
                'sections' => [
                    'custom_exhibits' => [
                        'title' => 'Custom Trade Show Exhibits',
                        'subtitle' => 'Design. Build. Impress',
                        'description' => 'At Triumfo Inc., we design and build fully customized trade show exhibit booths that reflect your brand identity, engage visitors, and drive business success. Whether you\'re starting fresh or upgrading your presence, our custom trade show exhibit solutions ensure your booth makes a lasting impact.',
                        'process' => [
                            'Capture client objectives & space specs.',
                            '3D rendering & validation.',
                            'Transparent cost proposal & approval.',
                            'Fabricate with sustainable, durable materials.',
                            'Coordinate logistics & customs.',
                            'Turnkey on-site assembly.',
                            'Real-time technical & staff support.',
                            'Efficient dismantling & reuse catalog.'
                        ],
                        'image' => 'booth-design-with-hanging.webp',
                        'cta_text' => 'Custom Trade Show Displays',
                        'cta_link' => '/custom-exhibit-rental/'
                    ],
                    'rentals' => [
                        'title' => 'Trade Show Exhibit Booth Rentals',
                        'subtitle' => 'Cost-Effective & Hassle-Free Exhibit Solutions',
                        'description' => 'Looking for a stunning trade show exhibit booth without the commitment of ownership? Our trade show booth rental services offer a flexible, budget-friendly, and fully customizable solution for exhibitors who want maximum impact with minimal hassle.',
                        'image' => 'boothnew.webp',
                        'cta_text' => 'Trade Show Booth Rentals',
                        'cta_link' => '/trade-show-booth-display-rentals/',
                        'booth_sizes' => [
                            ['size' => '10x10', 'link' => '/10x10-trade-show-booth/'],
                            ['size' => '10x20', 'link' => '/10x20-trade-show-booth/'],
                            ['size' => '10x30', 'link' => '/10x30-trade-show-booth/'],
                            ['size' => '20x20', 'link' => '/20x20-trade-show-booth/'],
                            ['size' => '20x30', 'link' => '/20x30-trade-show-booth/'],
                            ['size' => '20x40', 'link' => '/20x40-trade-show-booth/'],
                            ['size' => '30x30', 'link' => '/30x30-trade-show-booth/'],
                            ['size' => '30x40', 'link' => '/30x40-trade-show-booth/'],
                            ['size' => '40x40', 'link' => '/40x40-trade-show-booth/'],
                            ['size' => '40x50', 'link' => '/40x50-trade-show-booth/']
                        ]
                    ],
                    'double_decker' => [
                        'title' => 'Double-Decker Trade Show Exhibit Booth',
                        'subtitle' => 'Maximize Space, Elevate Your Brand',
                        'description' => 'A double-decker trade show exhibit booth is the ultimate way to stand out at events, offering extra space, premium branding, and an exclusive VIP experience. Designed for exhibitors who want to make a bold statement, these two-story exhibits maximize your floor space while creating a visually striking presence.',
                        'features' => [
                            ['title' => 'Increased Space', 'description' => 'Utilize the upper level for private meetings or lounges'],
                            ['title' => 'Enhanced Visibility', 'description' => 'A towering structure ensures maximum brand exposure'],
                            ['title' => 'Premium Experience', 'description' => 'Offer an exclusive area for VIP clients or product demos'],
                            ['title' => 'Turnkey Solutions', 'description' => 'We handle design, construction, logistics & installation']
                        ],
                        'image' => 'double decker exhibition stand design.webp',
                        'cta_text' => 'Request Free Concept & Pricing',
                        'cta_link' => '/get-free-3d-design/'
                    ],
                    'country_pavilion' => [
                        'title' => 'Country Pavilion Exhibit Booth',
                        'subtitle' => 'Showcase Your Nation on a Global Stage',
                        'description' => 'A country pavilion booth is a dynamic exhibition space designed to represent multiple companies, industries, and innovations from a single nation. These grand, collaborative booths provide a unified presence, promoting trade, culture, and business opportunities on an international platform.',
                        'features' => [
                            ['title' => 'Cohesive Branding', 'description' => 'A unified look that showcases national strengths'],
                            ['title' => 'Multi-Exhibitor Spaces', 'description' => 'Dedicated sections for businesses under one pavilion'],
                            ['title' => 'Engaging & Cultural Elements', 'description' => 'Integrate digital displays, traditional art & interactive zones'],
                            ['title' => 'Full Turnkey Solutions', 'description' => 'From design to on-site management, we handle it all']
                        ],
                        'image' => 'pavilion-exhibition-stand-builder.webp',
                        'cta_text' => 'Request Free Concept & Pricing',
                        'cta_link' => '/get-free-3d-design/'
                    ]
                ],
                'why_choose_us' => [
                    'title' => 'Why Triumfo Inc. is Among the Top Trade Show Exhibit Booth Design Companies?',
                    'description' => 'Triumfo Inc. is your go-to partner for custom trade show exhibit booths and trade show exhibit booth rental solutions in the USA. As one of the leading trade show booth design companies and trusted trade show exhibit companies, we bring over 25 years of experience and a proven track record of excellence.',
                    'features' => [
                        [
                            'title' => '25+ Years Of Expertise.',
                            'description' => 'Since 1999, Triumfo Inc. has been recognized as one of the leading trade show booth design companies and trade show booth builders in the United States. With more than 20,800 successful projects completed across five continents, we\'ve earned the trust of over 4,650 global clients.'
                        ],
                        [
                            'title' => 'Turnkey Solutions for Every Exhibitor.',
                            'description' => 'Whether you need a custom trade show booth or trade show exhibit booth rental, our turnkey services cover everything from design and fabrication to installation, dismantling, and even storage. As full-service expo stand builders, we manage every step of the process—so you can focus on engaging your audience.'
                        ],
                        [
                            'title' => 'In-House Manufacturing Capabilities.',
                            'description' => 'Our 80,000 sq. ft. facility is fully equipped to build high-quality, custom-designed trade show exhibit booth displays that reflect your brand identity. This in-house advantage enables us to control quality, timelines, and cost—ensuring on-time delivery without compromising on creativity or construction.'
                        ],
                        [
                            'title' => 'Skilled Team for Stress-Free Trade Shows participation.',
                            'description' => 'Our dedicated team of trade show exhibit booth designers, trade show exhibit booth builders, carpenters, painters, graphic designers, logistics experts, installation and dismantling crews, and on-site service providers ensures a hassle-free exhibit experience.'
                        ],
                        [
                            'title' => '1,000+ Customizable Trade Show Exhibit Booth Designs.',
                            'description' => 'Choose from over 1,000 trade show exhibit booth designs created by our experienced booth design team. Whether you\'re planning a compact exhibit or a large-scale exhibit, our creative and flexible designs fit all space sizes, industries, and budgets.'
                        ],
                        [
                            'title' => 'Transparent Pricing. No Hidden Costs.',
                            'description' => 'We believe in honest and transparent pricing. As reliable trade show booth builder, we provide detailed cost breakdowns and customized packages to suit your specific trade show needs—no hidden fees, just straightforward value.'
                        ],
                        [
                            'title' => 'Innovation That Engages',
                            'description' => 'Our custom trade show booth displays go beyond the ordinary. We integrate technology like AR/VR, interactive screens, and immersive experiences to make your booth a visitor magnet. Our exhibition builder team ensures every element is aligned with your brand goals and visitor expectations.'
                        ]
                    ]
                ],
                'testimonials' => [
                    'title' => 'Trade Show Exhibit Booth Success Stories',
                    'description' => 'Discover how our custom trade show exhibit booths have elevated brand experiences across global events. Watch these video testimonials to hear firsthand how we brought our clients\' visions to life with innovative design, flawless execution, and dependable service.',
                    'videos' => [
                        [
                            'id' => 'sOuKNnrLzb0',
                            'title' => 'Client Testimonial Video 1',
                            'thumbnail' => 'https://i.ytimg.com/vi/sOuKNnrLzb0/hqdefault.jpg'
                        ],
                        [
                            'id' => 'U28Z9Kr90uE',
                            'title' => 'Client Testimonial Video 2',
                            'thumbnail' => 'https://i.ytimg.com/vi/U28Z9Kr90uE/hqdefault.jpg'
                        ],
                        [
                            'id' => 'fTs64_NWdUw',
                            'title' => 'Client Testimonial Video 3',
                            'thumbnail' => 'https://i.ytimg.com/vi/fTs64_NWdUw/hqdefault.jpg'
                        ]
                    ]
                ]
            ];

                // Add image URLs to portfolio items
                $portfolioWithImages = $portfolio->map(function ($item) {
                    $item->image_url = url("/api/images/portfolio/{$item->thumbnail}");
                    return $item;
                });

                return [
                    'navigation' => [
                        'mainmenu' => $mainmenu,
                        'submenu' => $submenu
                    ],
                    'portfolio' => $portfolioWithImages,
                    'major_cities' => $majorCities,
                    'rental_exhibitions' => $rentalExhibitions,
                    'recent_blogs' => $recentBlogs,
                    'upcoming_trade_shows' => $upcomingTradeShows,
                    'content' => $homeContent,
                    'image_base_url' => url('/api/images/web/')
                ];
            });

            return response()
                ->json([
                    'success' => true,
                    'data' => $payload
                ])
                ->header('Cache-Control', 'public, max-age=1800, s-maxage=1800');

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching home page data: ' . $e->getMessage()
            ], 500);
        }
    }
} 