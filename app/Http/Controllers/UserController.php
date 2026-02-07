<?php

/**
 * UserController
 *
 * RESTful controller for User resources.
 * - index(IndexUserRequest): lists users, supports filters (username, email) and is_trashed to return soft-deleted records; returns a UserResource collection.
 * - store(StoreUserRequest): creates a user with validated data and a generated 8-character password; returns 201 with UserResource.
 * - show(User): returns a single UserResource.
 * - update(UpdateUserRequest, int $userId): updates an existing user; returns 404 if not found.
 * - destroy(int $userId): soft-deletes a user; returns 404 if not found.
 * - restore(int $userId): restores a soft-deleted user; returns 404 if not found or not trashed.
 *
 * Uses request validation, the User model, and UserResource for JSON responses.
 */

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\IndexUserRequest;
use Illuminate\Http\Request;
use App\Http\Resources\UserResource;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(IndexUserRequest $request)
    {
        $data = $request->validated();
        $isTrashed = filter_var($data['is_trashed'] ?? null, FILTER_VALIDATE_BOOLEAN);

        $users = User::query()
        ->when(
            $request->has('username'),
            fn ($query) => $query->where('username', 'like', '%' . $request->input('username') . '%'))
        ->when(
            $request->has('email'),
            fn ($query) => $query->where('email', 'like', '%' . $request->input('email') . '%'))
        -> when (
            $isTrashed,
            fn ($query) => $query->onlyTrashed()
        )
        ->get();

        return UserResource::collection($users);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Str::random(8);

        $user = User::create($data);

        return response()->json(UserResource::make($user),201);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return UserResource::make($user);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, Int $userId)
    {
        $user = User::find($userId);
        if ($user === null) {
                return response()->json(["error"=>"El usuario no existe"],404);
            }
        $data = $request->validated();
        $user->fill($data);
        $user->save(); 
        return UserResource::make($user);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Int $userId)
    {
        $user = User::find($userId);
        if ($user === null) {
            return response()->json(["error"=>"El usuario no existe"], 404);
        }
        $user->delete();
        return response()->json(["message"=>"El usuario ha sido eliminado correctamente."], 200);

    }

    /**
     * Restore the specified resource from storage.
     */
    public function restore(Int $userId){
        //Buscarlo dentro de los eliminados
        $user = User::query()
        ->when(
            $userId !== null,
            fn($query) => $query->onlyTrashed()
        )
        ->where('id', $userId)
        ->first();

        if ($user === null || !$user->trashed()) {
            return response()->json(["error"=>"Usuario no existe dentro de la lista de eliminados"], 404);
        }
        $user->restore();
        return response()->json(["message"=>"Usuario restaurado correctamente."], 200);
    }
}
