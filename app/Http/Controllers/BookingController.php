<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        $user = Auth::guard('api')->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        return Booking::with('service')->where('user_id', $user->id)->get();
    }

    public function store(Request $request)
{
    // Validasi sederhana untuk memastikan semua data terisi
    if (!$request->pet_id || !$request->service_id || !$request->appointment_date) {
        return response()->json(['error' => 'Semua data wajib diisi'], 422);
    }

    $booking = Booking::create([
        'user_id' => Auth::guard('api')->id(),
        'service_id' => $request->service_id,
        'pet_id' => $request->pet_id, // Kolom yang baru kita tambahkan
        'appointment_date' => $request->appointment_date,
        'status' => 'pending'
    ]);

    return response()->json(['message' => 'Booking berhasil dibuat', 'data' => $booking]);
}

    public function show($uuid)
    {
        return Booking::with('service')->where('uuid', $uuid)->firstOrFail();
    }

    // PASTIKAN FUNGSI UPDATE INI ADA DI DALAM CLASS
    public function update(Request $request, $uuid)
    {
        $booking = Booking::where('uuid', $uuid)
                          ->where('user_id', Auth::guard('api')->id())
                          ->firstOrFail();

        $booking->update([
            'service_id' => $request->service_id,
            'appointment_date' => $request->appointment_date,
        ]);

        return response()->json(['message' => 'Booking berhasil diperbarui']);
    }

    public function destroy($uuid)
    {
        $booking = Booking::where('uuid', $uuid)
                          ->where('user_id', Auth::guard('api')->id())
                          ->firstOrFail();
        $booking->delete();
        return response()->json(['message' => 'Berhasil dihapus']);
    }

    public function myHistory()
    {
    $user = Auth::guard('api')->user();

    $history = Booking::with(['service', 'pet'])
                ->where('user_id', $user->id)
                ->orderBy('appointment_date', 'desc')
                ->get();

    return response()->json($history);
    }

    public function updateStatus(Request $request, $uuid)
{
    $user = Auth::guard('api')->user();
    $booking = Booking::where('uuid', $uuid)->firstOrFail();

    // Proteksi: Jika bukan admin, user hanya boleh mengubah status booking miliknya sendiri
    // (Opsional, jika Anda sudah punya kolom role)
    if ($booking->user_id !== $user->id) {
        return response()->json(['error' => 'Anda tidak berhak mengubah booking ini'], 403);
    }

    $booking->update(['status' => $request->status]);
    return response()->json(['message' => 'Status berhasil diupdate']);
}
}
