<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Vehicle\VehicleData;
use App\Models\Vehicle\VehicleMake;
use App\Models\Vehicle\VehicleModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class VehicleInfoController extends Controller
{
    public function makes(Request $request)
    {
        $vehicles = Cache::rememberForever('vehicles.all', fn () => VehicleMake::all());
        return response()->json($vehicles);
    }

    public function models(Request $request, VehicleMake $make)
    {
        $models = Cache::rememberForever('vehicle.' . $make->id . '.models', fn () => $make->models);
        return response()->json($models);
    }

    public function data(Request $request, VehicleMake $make, VehicleModel $model)
    {
        $data = Cache::rememberForever('vehicle.' . $make->id . '.model.' . $model->id . '.data', fn () => VehicleData::where('make_id', $make->id)->where('model_id', $model->id)->get());
        return response()->json($data);
    }


}
