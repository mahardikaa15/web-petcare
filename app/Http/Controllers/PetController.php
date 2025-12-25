<?php
namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PetController extends Controller
{
    public function index() {
        return Pet::where('user_id', Auth::guard('api')->id())->get();
    }

    public function store(Request $request) {
        $pet = Pet::create([
            'user_id' => Auth::guard('api')->id(),
            'name' => $request->name,
            'type' => $request->type,
            'breed' => $request->breed,
        ]);
        return response()->json($pet);
    }

    public function destroy($id) {
        Pet::where('id', $id)->where('user_id', Auth::guard('api')->id())->delete();
        return response()->json(['message' => 'Hewan dihapus']);
    }
}
