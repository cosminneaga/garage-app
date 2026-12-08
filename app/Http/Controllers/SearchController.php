<?php

namespace App\Http\Controllers;

use App\Enums\Related\RelatedModel;
use App\Models\Client;
use App\Models\Company;
use App\Models\Vehicle;
use App\Models\Vehicle\VehicleMake;
use App\Traits\RelatedModelGuard;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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
}
