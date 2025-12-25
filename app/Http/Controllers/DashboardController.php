<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // TAMBAHKAN BARIS INI
use App\Models\Pet;                  // TAMBAHKAN BARIS INI
use App\Models\Booking;              // TAMBAHKAN BARIS INI

class DashboardController extends Controller
{
    public function index() {
        $user = Auth::guard('api')->user();

        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return response()->json([
            'user_name' => $user->name,
            'total_pets' => Pet::where('user_id', $user->id)->count(),
            'active_bookings' => Booking::where('user_id', $user->id)
                                ->where('status', 'pending')
                                ->count(),
        ]);
    }
}
