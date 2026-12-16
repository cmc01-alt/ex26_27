<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Resources\UserResource;
use App\Http\Requests\UserRequest;
use Exception;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with(['role'])->get();
        return UserResource::collection($users)->additional(['meta' => 'Usuaris mostrats correctament']);
    }

    public function show(User $user)
    {
        $user->load('role')->load('comments')->load('comments.images');
        return (new UserResource($user))->additional(['meta' => 'Usuari mostrat correctament']);
    }

    public function update(UserRequest $request, User $user)
    {
        $user->update([
            'first_name' => $request->name,
            'last_name'  => $request->lastname,
            'dni'        => $request->dni,
            'phone'      => $request->phone,
        ]);
        return (new UserResource($user->load('role')))->additional(['meta' => 'Usuari modificat correctament']);
    }

    public function destroy(User $user)
    {
        try {
            foreach ($user->comments as $comment) {
                $comment->images()->delete();
            }
            $user->comments()->delete();
            $user->tokens()->delete();
            $user->delete();
            return (new UserResource($user))->additional(['meta' => 'Usuari eliminat correctament']);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'S\'ha produït un error',
                'error_details' => $e->getMessage()
            ], 200);
        }
    }
}
