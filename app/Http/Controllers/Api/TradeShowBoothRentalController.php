<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\navigation;
use App\Models\rentalexhibition;

class TradeShowBoothRentalController extends Controller
{
    /**
     * Get trade show booth rental page data - matches PageController exactly
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getTradeShowBoothRentalData(Request $request)
    {
        try {
            // Get page metadata - matches PageController
            $pagedata = navigation::where('p_slug', 'trade-show-booth-display-rentals')->get();
            
            // Get booth size counts - matches PageController exactly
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

            // Predefined values for dropdowns - hardcoded as requested
            $cities = [
                'Las Vegas', 'Chicago', 'Orlando', 'Anaheim', 'San Diego', 
                'Los Angeles', 'Atlanta', 'New York', 'Utah', 'San Francisco', 
                'Dallas', 'Seattle', 'Washington DC', 'Salt Lake City', 
                'New Orleans', 'Boston', 'Miami', 'Indianapolis', 'Long Beach', 
                'Houston', 'Other City'
            ];

            $boothSizes = [
                '10x10', '10x20', '10x30', '20x20', '20x30', 
                '20x40', '30x30', '30x40', '40x40'
            ];

            return response()->json([
                'success' => true,
                'data' => [
                    'cities' => $cities,
                    'booth_sizes' => $boothSizes,
                    'page_data' => $pagedata,
                    'booth_counts' => [
                        '10x10' => $counttenbyten,
                        '10x20' => $counttenbytwnty,
                        '10x30' => $counttenbythirty,
                        '20x20' => $counttwntybytwnty,
                        '20x30' => $counttwntybythirty,
                        '20x40' => $counttwntybyfourty,
                        '30x30' => $countthirtybythirty,
                        '30x40' => $countthirtybyfourty,
                        '40x40' => $countfourtybyfourtyn,
                        '50x40' => $countfourtybyfifty
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching trade show booth rental data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search booth rentals by booth size - matches RentalController@searchboothsizes exactly
     * 
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function searchBoothsHtml(Request $request)
    {
        try {
            $boothsizedata = $request->input('booth_size');
            $output = '';
            
            $searchdata = DB::table('rentalexhibitions')
                ->select('rentalexhibitions.id', 'rentalexhibitions.skucode', 'rentalexhibitions.url', 'rentalexhibitions.boothsize', 'rentalexhibitions.thumbnail', 'rentalexhibitions.alttag')
                ->where([['rentalexhibitions.boothsize', $boothsizedata]])
                ->get();
                
            $searchresult = $searchdata->toArray();
            
            if (!empty($searchresult)) {
                foreach ($searchdata as $row) {
                    $output .= '<div class="col-md-4">';
                    $output .= '<div class="item-list">';
                    $output .= '<a href="/' . $row->boothsize . '-trade-show-booth/' . $row->url . '/"><img src="/uploads/rentalexhibition/' . $row->thumbnail . '" class="img-fluid" width="350" height="350" loading="lazy" alt=""></a>';
                    $output .= '<div class="product-details">';
                    $output .= '<a href="/' . $row->boothsize . '-trade-show-booth/' . $row->url . '/">' . $row->skucode . '</a>';
                    $output .= '<a href="/' . $row->boothsize . '-trade-show-booth/' . $row->url . '/#quoterequest">CONTACT US</a>';
                    $output .= '</div>';
                    $output .= '</div>';
                    $output .= '</div>';
                }
                return response($output);
            } else {
                $noresult = '<div class="noresult">
                <div class="caption"><span>Opps!</span> The Trade Show you are looking for is unavailable right now. <br>Kindly come back later.</div>
                <div class="getquoteebg"><a href="/trade-show-booth-rental/">View Other Booth Sizes</a></div>
                 </div>';
                return response($noresult);
            }
        } catch (\Exception $e) {
            return response('Error: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get booth rental details by ID
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getBoothRentalDetails($id)
    {
        try {
            $boothRental = DB::table('rentalexhibitions')
                ->select(
                    'rentalexhibitions.*',
                    'navigations.p_slug',
                    'navigations.p_name as category_name'
                )
                ->leftJoin('navigations', 'navigations.id', '=', 'rentalexhibitions.navid')
                ->where([
                    ['rentalexhibitions.id', $id],
                    ['rentalexhibitions.status', '1']
                ])
                ->first();

            if (!$boothRental) {
                return response()->json([
                    'success' => false,
                    'message' => 'Booth rental not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $boothRental
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching booth rental details',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
