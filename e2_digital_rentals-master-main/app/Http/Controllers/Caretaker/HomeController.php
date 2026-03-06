<?php

namespace App\Http\Controllers\Caretaker;

use App\Http\Controllers\Controller;
use App\Models\House;
// use App\Models\LandlordRemittance;
use App\Models\Property;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $owned_properties = Property::where('caretaker_id', auth()->id())->count();
        $owned_houses = House::where('caretaker_id', auth()->id())->count();
        
        return view('caretaker.home.index', compact('owned_properties', 'owned_houses'));
    }

    public function settings()
    {
        return view('caretaker.home.settings');
    }

    public function notifications()
    {
        return view('caretaker.home.notifications');
    }
}
