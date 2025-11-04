<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\majorcitymodel;

class CityApiController extends Controller
{
    /**
     * Get all major exhibiting cities organized by regions
     */
    public function getMajorExhibitingCities()
    {
        $cities = [
            'america' => [
                [
                    'name' => 'Las Vegas',
                    'url' => 'trade-show-booth-rental-and-exhibits-las-vegas',
                    'display_name' => 'Las Vegas',
                    'region' => 'America'
                ]
            ],
            'europe' => [
                [
                    'name' => 'Germany',
                    'url' => 'exhibition-stand-germany',
                    'display_name' => 'Germany',
                    'region' => 'Europe'
                ],
                [
                    'name' => 'Spain',
                    'url' => 'exhibition-stand-spain',
                    'display_name' => 'Spain',
                    'region' => 'Europe'
                ],
                [
                    'name' => 'France',
                    'url' => 'exhibition-stand-france',
                    'display_name' => 'France',
                    'region' => 'Europe'
                ],
                [
                    'name' => 'United Kingdom',
                    'url' => 'exhibition-stand-united-kingdom',
                    'display_name' => 'United Kingdom',
                    'region' => 'Europe'
                ],
                [
                    'name' => 'Netherlands',
                    'url' => 'exhibition-stand-netherlands',
                    'display_name' => 'Netherlands',
                    'region' => 'Europe'
                ],
                [
                    'name' => 'Switzerland',
                    'url' => 'exhibition-stand-switzerland',
                    'display_name' => 'Switzerland',
                    'region' => 'Europe'
                ],
                [
                    'name' => 'Italy',
                    'url' => 'exhibition-stand-italy',
                    'display_name' => 'Italy',
                    'region' => 'Europe'
                ],
                [
                    'name' => 'Austria',
                    'url' => 'exhibition-stand-austria',
                    'display_name' => 'Austria',
                    'region' => 'Europe'
                ]
            ],
            'middle_east' => [
                [
                    'name' => 'Dubai',
                    'url' => 'https://www.triumfo.ae/',
                    'display_name' => 'Dubai',
                    'region' => 'Middle East'
                ]
            ]
        ];

        // Get dynamic city data from database if available
        try {
            $dynamicCities = majorcitymodel::where('status', 1)->get();
          
            
            if ($dynamicCities->count() > 0) {
                $cities['america'] = array_merge($cities['america'], $dynamicCities->map(function($city) {
                    return [
                        'name' => $city->citydisplay,
                        'url' => $city->url,
                        'display_name' => $city->citydisplay,
                        'city_banner' => $city->citybanner,
                        'region' => 'America'
                    ];
                })->toArray());
            }
        } catch (\Exception $e) {
            // If database table doesn't exist, continue with static data
        }

        return response()->json([
            'success' => true,
            'data' => [
                'regions' => [
                    'america' => [
                        'title' => 'America',
                        'cities' => $cities['america']
                    ],
                    'europe' => [
                        'title' => 'Europe',
                        'cities' => $cities['europe']
                    ],
                    'middle_east' => [
                        'title' => 'Middle East',
                        'cities' => $cities['middle_east']
                    ]
                ],
                'total_cities' => count($cities['america']) + count($cities['europe']) + count($cities['middle_east']),
                'base_url' => config('app.url')
            ]
        ]);
    }

    /**
     * Get individual city data by slug
     */
    public function getCityBySlug($slug)
    {
        try {
            $city = majorcitymodel::where('url', $slug)->where('status', 1)->first();
            
            if (!$city) {
                return response()->json([
                    'success' => false,
                    'message' => 'City not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'type' => 'city',
                'data' => [
                    'id' => $city->id,
                    'name' => $city->cityname,
                    'display_name' => $city->citydisplay,
                    'url' => $city->url,
                    'toptitle' => $city->toptitle ?? '',
                    'topdesc' => $city->topdesc ?? '',
                    'status' => $city->status,
                    'whychoosetitle' => $city->whychoosetitle,
                    'whychoosedesc' => $city->whychoosedesc,
                    'created_at' => $city->created_at,
                    'updated_at' => $city->updated_at
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving city data'
            ], 500);
        }
    }

    /**
     * Get all cities list
     */
    public function getAllCities()
    {
        try {
            $cities = majorcitymodel::where('status', 1)->get();
            
            return response()->json([
                'success' => true,
                'data' => $cities->map(function($city) {
                    return [
                        'id' => $city->id,
                        'name' => $city->cityname,
                        'display_name' => $city->citydisplay,
                        'url' => $city->url,
                        'status' => $city->status
                    ];
                }),
                'total' => $cities->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving cities data'
            ], 500);
        }
    }

    /**
     * Get cities by region
     */
    public function getCitiesByRegion($region)
    {
        $validRegions = ['america', 'europe', 'middle_east'];
        
        if (!in_array($region, $validRegions)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid region specified'
            ], 400);
        }

        $cities = [
            'america' => [
                [
                    'name' => 'Las Vegas',
                    'url' => 'trade-show-booth-rental-and-exhibits-las-vegas',
                    'display_name' => 'Las Vegas',
                    'region' => 'America'
                ]
            ],
            'europe' => [
                [
                    'name' => 'Germany',
                    'url' => 'exhibition-stand-germany',
                    'display_name' => 'Germany',
                    'region' => 'Europe'
                ],
                [
                    'name' => 'Spain',
                    'url' => 'exhibition-stand-spain',
                    'display_name' => 'Spain',
                    'region' => 'Europe'
                ],
                [
                    'name' => 'France',
                    'url' => 'exhibition-stand-france',
                    'display_name' => 'France',
                    'region' => 'Europe'
                ],
                [
                    'name' => 'United Kingdom',
                    'url' => 'exhibition-stand-united-kingdom',
                    'display_name' => 'United Kingdom',
                    'region' => 'Europe'
                ],
                [
                    'name' => 'Netherlands',
                    'url' => 'exhibition-stand-netherlands',
                    'display_name' => 'Netherlands',
                    'region' => 'Europe'
                ],
                [
                    'name' => 'Switzerland',
                    'url' => 'exhibition-stand-switzerland',
                    'display_name' => 'Switzerland',
                    'region' => 'Europe'
                ],
                [
                    'name' => 'Italy',
                    'url' => 'exhibition-stand-italy',
                    'display_name' => 'Italy',
                    'region' => 'Europe'
                ],
                [
                    'name' => 'Austria',
                    'url' => 'exhibition-stand-austria',
                    'display_name' => 'Austria',
                    'region' => 'Europe'
                ]
            ],
            'middle_east' => [
                [
                    'name' => 'Dubai',
                    'url' => 'https://www.triumfo.ae/',
                    'display_name' => 'Dubai',
                    'image' =>'1722259073.webp',
                    'region' => 'Middle East'
                ]
            ]
        ];

        // Add dynamic cities for America region
        if ($region === 'america') {
            try {
                $dynamicCities = majorcitymodel::where('status', 1)->get();
                
                if ($dynamicCities->count() > 0) {
                    $cities['america'] = array_merge($cities['america'], $dynamicCities->map(function($city) {
                        return [
                            'name' => $city->cityname,
                            'url' => $city->url,
                            'display_name' => $city->citydisplay,
                            'region' => 'America'
                        ];
                    })->toArray());
                }
            } catch (\Exception $e) {
                // If database table doesn't exist, continue with static data
            }
        }

        return response()->json([
            'success' => true,
            'data' => [
                'region' => $region,
                'title' => ucfirst($region),
                'cities' => $cities[$region],
                'total' => count($cities[$region])
            ]
        ]);
    }
}
