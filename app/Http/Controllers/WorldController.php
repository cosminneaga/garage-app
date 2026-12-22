<?php

namespace App\Http\Controllers;

use App\Models\World\Country;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class WorldController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->value();
        // dd(memory_get_usage(true));
        // $countries = Cache::rememberForever('countries.search.' . $search, fn () => Country::with([
        //     'states' => fn ($query) => $query->select('id', 'country_id', 'name', 'country_code'),
        //     'states.cities' => fn ($query) => $query->select('id', 'state_id', 'country_id', 'name', 'country_code'),
        // ])
        //     ->where('name', 'LIKE', "%{$search}%")
        //     ->limit(10)
        //     ->get(['id', 'name', 'region']));


        // $countries = Country::with(['states', 'cities'])->where('name', 'LIKE', "%{$search}%")
        //     ->limit(10)
        //     ->get(['id', 'name', 'region']);

        // return response()->json($countries);


        $start = hrtime(true);

        $cities = DB::connection('world')
            ->table('cities')
            ->where('country_id', 181)
            ->get();

        $duration = (hrtime(true) - $start) / 1e6;
        $start = hrtime(true);

        $json = json_encode($cities);
        $serializationTime = (hrtime(true) - $start) / 1e6;

        dd([
            'type' => 'Query Builder',
            'query_ms' => $duration,
            'json_ms' => $serializationTime,
            'records' => $cities->count(),
            'memory_mb' => memory_get_peak_usage(true) / 1024 / 1024,
            'json_size_mb' => strlen($json) / 1024 / 1024,
        ]);
    }

    public function country(Country $country): JsonResponse
    {
        $resource = Cache::rememberForever('countries.' . $country->id, fn () => Country::with(['states', 'states.cities'])->find($country->id));
        return response()->json($resource);
    }
}
