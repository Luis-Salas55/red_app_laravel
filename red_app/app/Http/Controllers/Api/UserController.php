<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\User\UserCollection;
use App\Http\Resources\User\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     * It uses GET
     */
    public function index()
    {
        return UserCollection::make(User::all());
    }

    /**
     * Store a newly created resource in storage.
     * It uses POST
     */
    public function store(Request $request): JsonResponse
    {
        $user = User::create($request->all());
        $userName = $user->name;

        return response()->json([
            'message' => "User '{$userName}' created successfully",
        ], 200);
    }

    /**
     * Display the specified resource.
     * It uses GET with a endpoint
     */
    public function show(User $user)
    {
        return UserResource::make($user);
    }

    /**
     * Update the specified resource in storage.
     * It uses PUT or PATCH
     */
    public function update(Request $request, user $user): JsonResponse
    {
        $userName = $user->name;
        $user->update($request->all());

        return response()->json([
            'message' => "User '{$userName}' modified successfully",
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     * It uses DELETE with a endpoint
     */
    public function destroy(User $user): JsonResponse
    {
        $userName = $user->name;
        $user->delete();

        return response()->json([
            'message' => "User '{$userName}' deleted successfully",
        ], 200);
    }
}
