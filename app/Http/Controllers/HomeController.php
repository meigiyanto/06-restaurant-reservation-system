<?php

namespace App\Http\Controllers;

use App\Models\RestaurantTable;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'tables' => RestaurantTable::active()->orderBy('capacity')->orderBy('code')->get(),
            'slots' => config('restaurant.slots'),
        ]);
    }
}
