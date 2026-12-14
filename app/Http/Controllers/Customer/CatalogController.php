<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MerchantProfile;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Menu::with('merchantProfile')->whereHas('merchantProfile');

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%")
                  ->orWhereHas('merchantProfile', function ($mp) use ($keyword) {
                      $mp->where('company_name', 'like', "%{$keyword}%");
                  });
            });
        }

        if ($request->filled('city')) {
            $city = $request->city;
            $query->whereHas('merchantProfile', function ($mp) use ($city) {
                $mp->where('city', 'like', "%{$city}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', 'like', "%{$request->category}%");
        }

        $menus = $query->latest()->get();
        $cities = MerchantProfile::select('city')->distinct()->orderBy('city')->pluck('city');
        $categories = Menu::select('category')->distinct()->orderBy('category')->pluck('category');

        return view('customer.catalog', compact('menus', 'cities', 'categories'));
    }
}