<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Airport;
use App\Models\City;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->query('q', '');
        $limit = $request->query('limit', 10);

        // ---------------------------------------------------
        // RETURN DEFAULT RESULTS WHEN NOTHING IS SEARCHED
        // ---------------------------------------------------
        if (trim($query) === '') {
            $results = collect();

            // Fetch London city
            $london = City::with('country')
                ->where('name', 'London')
                ->first();

            // Fetch all airports in London
            $londonAirports = Airport::with(['city', 'country'])
                ->whereHas('city', fn($c) => $c->where('name', 'London'))
                ->get();

            // Add London city
            if ($london) {
                $results->push([
                    'id' => 'city-' . $london->id,
                    'val' => 'city-' . $london->id,
                    'title' => $london->name,
                    'thumbnail' => asset('city-icon.webp'),
                    'description' => $london->country
                        ? "A City of {$london->country->name}, {$london->country->continent}"
                        : "A City",
                    'type' => 'City',
                ]);
            }

            // Add London airports
            foreach ($londonAirports as $a) {
                $results->push([
                    'id' => 'airport-' . $a->id,
                    'val' => 'airport-' . $a->id,
                    'title' => $a->name . ' [' . strtoupper($a->code) . ']',
                    'thumbnail' => asset('plane-icon.webp'),
                    'description' => $a->city && $a->country
                        ? "Airport in {$a->city->name}, {$a->country->name}"
                        : ($a->country
                            ? "Airport in {$a->country->name}"
                            : "Airport"),
                    'type' => 'Airport',
                ]);
            }

            return response()->json([
                'results' => $results
            ]);
        }

        // ---------------------------------------------------
        // NORMAL SEARCH BEGINS HERE (when query is not empty)
        // ---------------------------------------------------

        $results = collect();

        // --------------- AIRPORT SEARCH ---------------
        $exactAirports = Airport::with(['city', 'country'])
            ->where('code', $query)
            ->orWhere('name', $query)
            ->limit($limit)
            ->get();

        if ($exactAirports->isEmpty()) {
            $exactAirports = Airport::with(['city', 'country'])
                ->where('code', 'like', "%{$query}%")
                ->orWhere('name', 'like', "%{$query}%")
                ->limit($limit)
                ->get();
        }

        $airports = $exactAirports->map(fn($a) => [
            'id' => 'airport-' . $a->id,
            'val' => 'airport-' . $a->id,
            'title' => $a->name . ' [' . strtoupper($a->code) . ']',
            'thumbnail' => asset('plane-icon.webp'),
            'description' => $a->city && $a->country
                ? "Airport in {$a->city->name}, {$a->country->name}"
                : ($a->country
                    ? "Airport in {$a->country->name}"
                    : "Airport"),
            'type' => 'Airport',
        ]);

        $results = $results->merge($airports);

        // --------------- CITY SEARCH ---------------
        if ($exactAirports->isEmpty()) {
            $exactCities = City::with('country')
                ->where('name', $query)
                ->limit($limit)
                ->get();

            if ($exactCities->isEmpty()) {
                $exactCities = City::with('country')
                    ->where('name', 'like', "%{$query}%")
                    ->limit($limit)
                    ->get();
            }

            $cities = $exactCities->map(fn($c) => [
                'id' => 'city-' . $c->id,
                'val' => 'city-' . $c->id,
                'title' => $c->name,
                'thumbnail' => asset('city-icon.webp'),
                'description' => $c->country
                    ? "A City of {$c->country->name}, {$c->country->continent}"
                    : "A City",
                'type' => 'City',
            ]);

            $results = $results->merge($cities);
        }

        return response()->json([
            'results' => $results
        ]);
    }



}