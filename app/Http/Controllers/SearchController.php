<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $query = $request->input('q');
        $type = $request->input('type', 'all'); // all, facility, equipment
        $location = $request->input('location');
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $facilities = collect();
        $equipment = collect();

        if ($type === 'all' || $type === 'facility') {
            $facilityQuery = Facility::query()
                ->where('is_active', true)
                ->where('is_approved', true);

            if ($query) {
                $facilityQuery->where(function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                      ->orWhere('description', 'like', "%{$query}%");
                });
            }

            if ($location) {
                $facilityQuery->where('location', 'like', "%{$location}%");
            }

            if ($minPrice) {
                $facilityQuery->where('base_price', '>=', $minPrice);
            }

            if ($maxPrice) {
                $facilityQuery->where('base_price', '<=', $maxPrice);
            }

            if ($startDate && $endDate) {
                $facilityQuery->whereDoesntHave('bookingItems', function ($q) use ($startDate, $endDate) {
                    $q->whereHas('booking', function ($bq) use ($startDate, $endDate) {
                        $bq->where(function ($timeQ) use ($startDate, $endDate) {
                             $timeQ->whereBetween('start_time', [$startDate, $endDate])
                                   ->orWhereBetween('end_time', [$startDate, $endDate])
                                   ->orWhere(function ($overlap) use ($startDate, $endDate) {
                                       $overlap->where('start_time', '<', $startDate)
                                               ->where('end_time', '>', $endDate);
                                   });
                        })->where('status', '!=', 'cancelled')
                          ->where('status', '!=', 'rejected');
                    });
                });
            }

            $facilities = $facilityQuery->get();
        }

        if ($type === 'all' || $type === 'equipment') {
            $equipmentQuery = Equipment::query()
                ->where('is_active', true)
                ->where('is_approved', true);

            if ($query) {
                $equipmentQuery->where(function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                      ->orWhere('type', 'like', "%{$query}%");
                });
            }

            if ($location) {
                $equipmentQuery->whereHas('facility', function ($q) use ($location) {
                    $q->where('location', 'like', "%{$location}%");
                });
            }

            if ($minPrice) {
                $equipmentQuery->where('price', '>=', $minPrice);
            }

            if ($maxPrice) {
                $equipmentQuery->where('price', '<=', $maxPrice);
            }
            
            if ($startDate && $endDate) {
                $equipmentQuery->whereDoesntHave('bookingItems', function ($q) use ($startDate, $endDate) {
                    $q->whereHas('booking', function ($bq) use ($startDate, $endDate) {
                         $bq->where(function ($timeQ) use ($startDate, $endDate) {
                             $timeQ->whereBetween('start_time', [$startDate, $endDate])
                                   ->orWhereBetween('end_time', [$startDate, $endDate])
                                   ->orWhere(function ($overlap) use ($startDate, $endDate) {
                                       $overlap->where('start_time', '<', $startDate)
                                               ->where('end_time', '>', $endDate);
                                   });
                        })->where('status', '!=', 'cancelled')
                          ->where('status', '!=', 'rejected');
                    });
                });
            }

            $equipment = $equipmentQuery->get();
        }

        $results = $facilities->merge($equipment);

        return view('search.index', compact('results', 'request'));
    }

    public function showFacility(Facility $facility): View
    {
        return view('search.facility', compact('facility'));
    }

    public function showEquipment(Equipment $equipment): View
    {
        return view('search.equipment', compact('equipment'));
    }
}
