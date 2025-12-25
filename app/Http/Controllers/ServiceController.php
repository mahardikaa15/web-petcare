<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
{
    $query = Service::query();

    // Filter berdasarkan nama jika ada input 'search'
    if ($request->has('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    // Filter berdasarkan harga maksimal
    if ($request->has('max_price')) {
        $query->where('price', '<=', $request->max_price);
    }

    return response()->json($query->get());
}
}
