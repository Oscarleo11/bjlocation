<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\City;
use App\Models\District;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    /**
     * Récupérer les villes d'un pays (pour le dropdown dynamique)
     */
    public function getCities(Country $country)
    {
        return response()->json($country->cities);
    }

    /**
     * Récupérer les quartiers d'une ville (pour le dropdown dynamique)
     */
    public function getDistricts(City $city)
    {
        return response()->json($city->districts);
    }
}
