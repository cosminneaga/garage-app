<?php

namespace App\Http\Controllers;

use App\Enums\Related\RelatedModel;
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Company;
use App\Models\Vehicle;
use App\Models\Vehicle\VehicleMake;
use App\Models\World\Country;
use App\Models\World\State;
use App\Traits\RelatedModelGuard;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    use RelatedModelGuard;

    public function vehicleInfo(Request $request): JsonResponse
    {
        $search = $request->string('search')->value();
        $makes = VehicleMake::search($search)
            ->get()
            ->unique('name')
            ->map(fn ($model) => $model->setVisible(['id', 'name']))
            ->values();

        return response()->json($makes->toArray());
    }

    public function companyVehicle(Request $request, Company $company): JsonResponse
    {
        self::guardInternal('show', RelatedModel::COMPANY, $company->id);
        self::guardInternal('showAll', RelatedModel::VEHICLE);

        $search = $request->string('search')->value();
        $internal = Vehicle::whereHas('companies', fn ($query) => $query->whereIn('companies.id', [$company->id]))->pluck('vehicles.id');
        $vehicles = Vehicle::search($search)
            ->whereIn('id', $internal)
            ->get();

        if (!count($vehicles)) {
            $vehicles = Vehicle::search('')->whereIn('id', $internal)->get();
        }

        return response()->json($vehicles);
    }

    public function companyClient(Request $request, Company $company): JsonResponse
    {
        self::guardInternal('show', RelatedModel::COMPANY, $company->id);
        self::guardInternal('showAll', RelatedModel::CLIENT);

        $search = $request->string('search')->value();
        $internal = Client::whereHas('companies', fn ($query) => $query->whereIn('companies.id', [$company->id]))->pluck('clients.id');
        $clients = Client::search($search)->whereIn('id', $internal)->get();

        if (!count($clients)) {
            $clients = Client::search('')->whereIn('id', $internal)->get();
        }

        return response()->json($clients);
    }
		
		public function countries(Request $request): JsonResponse
    {
        $search = $request->string('search')->value();
        $countries = DB::connection('world')
            ->table('countries')
            ->where('name', 'LIKE', "%{$search}%")
						->orWhere('id', $search)
            ->limit(10)
            ->get();

        return response()->json($countries);
    }

		public function states(Request $request, Country $country): JsonResponse
		{
			$search = $request->string('search')->value();
			$states = DB::connection('world')
				->table('states')
				->where('country_id', $country->id)
				->where(fn ($query) => $query->where('name', 'LIKE', "%{$search}%")->orWhere('id', $search))
				->get();

			return response()->json($states);
		}

		public function cities(Request $request, State $state): JsonResponse
		{
			$search = $request->string('search')->value();
			$cities = DB::connection('world')
				->table('cities')
				->where('state_id', $state->id)
				->where(fn ($query) => $query->where('name', 'LIKE', "%{$search}%")->orWhere('id', $search))
				->get();

			return response()->json($cities);
		}
}
