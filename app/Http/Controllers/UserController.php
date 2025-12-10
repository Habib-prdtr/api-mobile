<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    public function index()
    {
        try {
            $user = Auth::user();

            // Cek apakah user admin
            if ($user->role !== 'admin') {
                return response()->json([
                    'message' => 'Forbidden, hanya admin yang boleh mengakses'
                ], 403);
            }

            // Kalau admin, baru tampilkan semua user
            $users = User::all();

            return response()->json([
                'message' => 'List semua user',
                'data' => UserResource::collection($users)
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request)
    {
        try {
            $user = Auth::user();

            $user->update([
                'name'  => $request->name ?? $user->name,
                'email' => $request->email ?? $user->email,
            ]);

            return response()->json([
                'message' => 'Update profile berhasil',
                'data' => new UserResource($user)
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan',
                'error' => $e->getMessage(),
            ], 500);
        }
    }


    public function delete()
    {
        try {
            $user = Auth::user();
            $user->delete();

            return response()->json([
                'message' => 'Akun berhasil dihapus'
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
