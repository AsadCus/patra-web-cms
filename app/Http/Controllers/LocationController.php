<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\District;
use App\Models\Subdistrict;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function getCities(Request $request){
        $provinceId = $request->input('province_id');
        $cities = City::where('prov_id', $provinceId)->get();
        return response()->json($cities);
    }

    public function getDistricts(Request $request){
        $cityId = $request->input('city_id');
        $districts = District::where('city_id', $cityId)->get();
        return response()->json($districts);
    }

    public function getSubdistricts(Request $request){
        $districtId = $request->input('district_id');
        $subdistricts = Subdistrict::where('dis_id', $districtId)->get();
        return response()->json($subdistricts);
    }
}
