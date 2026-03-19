<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    /**
     * Fetch all users from the database.
     */
    public function index(): JsonResponse
{
    $users = User::all(['name', 'email', 'created_at'])->map(function ($user) {
        return [
            'name' => $user->name,
            'email' => $user->email,
            'created_at' => $user->created_at->format('Y-m-d'), // Formatting here
        ];
    });

    return response()->json([
        'success' => true,
        'data' => $users,
        'message' => 'Users retrieved successfully.'
        ], 200);
    }
}