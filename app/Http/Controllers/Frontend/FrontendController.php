<?php

namespace App\Http\Controllers\Frontend;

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
use Illuminate\Support\Facades\Log;

class FrontendController extends Controller
{
    /**
     * Get navigation data for all pages
     */
    private function getNavigationData()
    {
        $mainmenu = navigation::where([
            ['parent', '0'], 
            ['status', '1'], 
            ['menu_type', 'header']
        ])->orderby('id', 'ASC')->get();

        $submenu = DB::table('navigations as n1') 
            ->Join('navigations as n2','n1.id', '=', 'n2.parent')
            ->where([
                ['n1.menu_type','=','header'],
                ['n1.status','=','1']
            ])
            ->select('n2.*', 'n1.id as parent')
            ->get();

        return compact('mainmenu', 'submenu');
    }

    /**
     * Home page
     */
    public function index()
    {
        try {
            // Get home data directly from API controller logic
            $apiController = new \App\Http\Controllers\Api\HomeController();
            $response = $apiController->index();
            $responseData = json_decode($response->getContent(), true);
            
            if (!$responseData || !isset($responseData['success']) || !$responseData['success']) {
                throw new \Exception($responseData['message'] ?? 'Unable to load home page data');
            }
            
            $homeData = $responseData['data'] ?? null;
            if (!$homeData) {
                throw new \Exception('Home page data is empty');
            }

            // Get navigation data with error handling
            try {
                $navigation = $this->getNavigationData();
            } catch (\Exception $e) {
                // If navigation fails, use empty arrays
                $navigation = ['mainmenu' => collect([]), 'submenu' => collect([])];
            }
            
            return view('frontend.home', array_merge($navigation, [
                'homeData' => $homeData,
                'meta_title' => 'Trade Show Exhibit Booth Design & Build | Exhibit Rentals',
                'meta_description' => 'Looking for a trade show exhibit booth? Triumfo Inc. is a leader in providing all types of trade show exhibit booths with full services across the United States.',
                'meta_keywords' => 'trade show booth, exhibit booth, custom booth, booth rental, trade show display, exhibition booth, trade show exhibit, booth design, booth rental las vegas, booth rental chicago, booth rental orlando'
            ]));
        } catch (\Exception $e) {
            Log::error('Home page error: ' . $e->getMessage());
            return response()->view('frontend.home', [
                'homeData' => ['content' => [], 'portfolio' => [], 'major_cities' => []],
                'mainmenu' => collect([]),
                'submenu' => collect([]),
                'meta_title' => 'Trade Show Exhibit Booth Design & Build | Exhibit Rentals',
                'meta_description' => 'Looking for a trade show exhibit booth? Triumfo Inc. is a leader in providing all types of trade show exhibit booths with full services across the United States.',
            ], 200);
        }
    }

    /**
     * About page
     */
    public function about()
    {
        $navigation = $this->getNavigationData();
        return view('frontend.about', array_merge($navigation, [
            'meta_title' => 'About Triumfo Inc. - Trade Show Booth Design Company',
            'meta_description' => 'Learn about Triumfo Inc., a leading trade show exhibit booth design and rental company with over 25 years of experience.',
        ]));
    }

    /**
     * Services page
     */
    public function services()
    {
        $navigation = $this->getNavigationData();
        return view('frontend.services', array_merge($navigation, [
            'meta_title' => 'Turnkey Trade Show Booth Services - Triumfo Inc.',
            'meta_description' => 'Comprehensive turnkey trade show booth services including 3D design, production, logistics, installation and project management.',
        ]));
    }

    /**
     * Contact page
     */
    public function contact()
    {
        $navigation = $this->getNavigationData();
        return view('frontend.contact', array_merge($navigation, [
            'meta_title' => 'Contact Us - Triumfo Inc.',
            'meta_description' => 'Get in touch with Triumfo Inc. for trade show booth design and rental services.',
        ]));
    }

    /**
     * Blog listing page
     */
    public function blog(Request $request)
    {
        $navigation = $this->getNavigationData();
        $page = (int) $request->get('page', 1);
        $blogdata = blog::where('status', '1')
            ->orderBy('id', 'DESC')
            ->paginate(9, ['*'], 'page', $page);
        
        return view('frontend.blog', array_merge($navigation, [
            'blogdata' => $blogdata,
            'meta_title' => 'Blog - Triumfo Inc.',
            'meta_description' => 'Read the latest articles and insights about trade show booth design and exhibition services.',
        ]));
    }

    /**
     * Blog detail page
     */
    public function blogDetail($slug)
    {
        $navigation = $this->getNavigationData();
        $blogdata = blog::where([['url', $slug], ['status', '1']])->firstOrFail();
        $limit = $blogdata->latestblog ?? 5;
        $sidebardata = blog::where('url', '!=', $slug)
            ->where('status', '1')
            ->inRandomOrder()
            ->limit($limit)
            ->get();
        
        return view('frontend.blog-detail', array_merge($navigation, [
            'blogdata' => $blogdata,
            'sidebardata' => $sidebardata,
            'meta_title' => ($blogdata->meta_title ?? $blogdata->blogtitle) . ' - Triumfo Inc.',
            'meta_description' => $blogdata->metadesc ?? substr(strip_tags($blogdata->blogdesc ?? ''), 0, 160),
        ]));
    }

    /**
     * Portfolio page
     */
    public function portfolio()
    {
        $navigation = $this->getNavigationData();
        $porfoliodata = portfolio::where('status', '1')
            ->orderby('sequence', 'ASC')
            ->get()
            ->map(function ($item) {
                $item->image_url = url("/api/images/portfolio/{$item->thumbnail}");
                return $item;
            });
        
        return view('frontend.portfolio', array_merge($navigation, [
            'porfoliodata' => $porfoliodata,
            'meta_title' => 'Portfolio - Trade Show Booth Designs - Triumfo Inc.',
            'meta_description' => 'View our portfolio of custom trade show booth designs and rental exhibitions.',
        ]));
    }

    /**
     * Testimonials page
     */
    public function testimonials()
    {
        $navigation = $this->getNavigationData();
        return view('frontend.testimonials', array_merge($navigation, [
            'meta_title' => 'Testimonials - Triumfo Inc.',
            'meta_description' => 'Read testimonials from our satisfied clients about our trade show booth design and rental services.',
        ]));
    }

    /**
     * Get Booth Quotation form page
     */
    public function getBoothQuotation()
    {
        $navigation = $this->getNavigationData();
        return view('frontend.get-booth-quotation', array_merge($navigation, [
            'meta_title' => 'Get Booth Quotation - Triumfo Inc.',
            'meta_description' => 'Request a free quotation for your trade show booth design and rental needs.',
        ]));
    }

    /**
     * Get Free 3D Design form page
     */
    public function getFree3dDesign()
    {
        $navigation = $this->getNavigationData();
        return view('frontend.get-free-3d-design', array_merge($navigation, [
            'meta_title' => 'Get Free 3D Design - Triumfo Inc.',
            'meta_description' => 'Request a free 3D design for your custom trade show exhibit booth.',
        ]));
    }

    /**
     * Schedule a Call form page
     */
    public function scheduleCall()
    {
        $navigation = $this->getNavigationData();
        return view('frontend.schedule-a-call', array_merge($navigation, [
            'meta_title' => 'Schedule a Call - Triumfo Inc.',
            'meta_description' => 'Schedule a call with our trade show booth design experts.',
        ]));
    }

    /**
     * Major Exhibiting Cities page
     */
    public function majorExhibitingCities()
    {
        $navigation = $this->getNavigationData();
        $apiController = new \App\Http\Controllers\Api\CityApiController();
        $response = $apiController->getMajorExhibitingCities();
        $responseData = json_decode($response->getContent(), true);
        $citydata = $responseData['data'] ?? null;
        
        return view('frontend.major-exhibiting-cities', array_merge($navigation, [
            'citydata' => $citydata,
            'meta_title' => 'Major Exhibiting Cities - Triumfo Inc.',
            'meta_description' => 'Find trade show booth rental services in major exhibiting cities across the USA and worldwide.',
        ]));
    }

    /**
     * Trade Show Booth Display Rentals page
     */
    public function tradeShowBoothDisplayRentals()
    {
        $navigation = $this->getNavigationData();
        $counttenbyten = rentalexhibition::where('boothsize', '10x10')->count();
        $counttenbytwnty = rentalexhibition::where('boothsize', '10x20')->count();
        $counttenbythirty = rentalexhibition::where('boothsize', '10x30')->count();
        $counttwntybytwnty = rentalexhibition::where('boothsize', '20x20')->count();
        $counttwntybythirty = rentalexhibition::where('boothsize', '20x30')->count();
        $counttwntybyfourty = rentalexhibition::where('boothsize', '20x40')->count();
        $countthirtybythirty = rentalexhibition::where('boothsize', '30x30')->count();
        $countthirtybyfourty = rentalexhibition::where('boothsize', '30x40')->count();
        $countfourtybyfourtyn = rentalexhibition::where('boothsize', '40x40')->count();
        $countfourtybyfifty = rentalexhibition::where('boothsize', '50x40')->count();
        
        return view('frontend.trade-show-booth-display-rentals', array_merge($navigation, [
            'counttenbyten' => $counttenbyten,
            'counttenbytwnty' => $counttenbytwnty,
            'counttenbythirty' => $counttenbythirty,
            'counttwntybytwnty' => $counttwntybytwnty,
            'counttwntybythirty' => $counttwntybythirty,
            'counttwntybyfourty' => $counttwntybyfourty,
            'countthirtybythirty' => $countthirtybythirty,
            'countthirtybyfourty' => $countthirtybyfourty,
            'countfourtybyfourtyn' => $countfourtybyfourtyn,
            'countfourtybyfifty' => $countfourtybyfifty,
            'meta_title' => 'Trade Show Booth Display Rentals - Triumfo Inc.',
            'meta_description' => 'Browse our collection of trade show booth display rentals in various sizes.',
        ]));
    }

    /**
     * Upcoming Trade Show listing page
     */
    public function upcomingTradeShow(Request $request)
    {
        $navigation = $this->getNavigationData();
        $page = (int) $request->get('page', 1);
        $search = $request->get('search', '');
        
        $query = tradeshow::where('status', '1');
        if ($search) {
            $query->where('event_name', 'like', "%{$search}%");
        }
        $shows = $query->orderby('start_date', 'ASC')
            ->paginate(12, ['*'], 'page', $page);
        
        return view('frontend.upcoming-trade-show', array_merge($navigation, [
            'shows' => $shows,
            'search' => $search,
            'meta_title' => 'Upcoming Trade Shows - Triumfo Inc.',
            'meta_description' => 'Browse upcoming trade shows and exhibitions where we provide booth rental services.',
        ]));
    }

    /**
     * Upcoming Trade Show detail page
     */
    public function upcomingTradeShowDetail($slug)
    {
        $navigation = $this->getNavigationData();
        $tradeshow = tradeshow::where([['slug', $slug], ['status', '1']])->firstOrFail();
        
        return view('frontend.upcoming-trade-show-detail', array_merge($navigation, [
            'tradeshow' => $tradeshow,
            'meta_title' => ($tradeshow->meta_title ?? $tradeshow->event_name) . ' - Triumfo Inc.',
            'meta_description' => $tradeshow->meta_desc ?? substr(strip_tags($tradeshow->description ?? ''), 0, 160),
        ]));
    }

    /**
     * FAQ page
     */
    public function faq()
    {
        $navigation = $this->getNavigationData();
        return view('frontend.faq', array_merge($navigation, [
            'meta_title' => 'FAQ - Frequently Asked Questions - Triumfo Inc.',
            'meta_description' => 'Find answers to frequently asked questions about trade show booth design and rental services.',
        ]));
    }

    /**
     * Thank You page
     */
    public function thankYou()
    {
        $navigation = $this->getNavigationData();
        return view('frontend.thank-you', array_merge($navigation, [
            'meta_title' => 'Thank You - Triumfo Inc.',
            'meta_description' => 'Thank you for contacting Triumfo Inc.',
        ]));
    }
}

