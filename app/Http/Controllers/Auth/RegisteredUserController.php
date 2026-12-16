<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use Exception;


class RegisteredUserController extends Controller
{
    public function store(Request $request)
    {
        try {
            $validated = $request->validate(
                [   'firstname' => 'required|string|max:100',
                    'lastname'  => 'required|string|max:100',
                    'email'     => 'required|string|email|max:100|unique:users',
                    'password'  => 'required|string|min:8',
                    'dni'       => 'required|string|max:20|unique:users',
                    'phone'     => 'nullable|string|max:20',
                    'password_confirmation' => 'required|string|same:password',
                ], [
                    'firstname.required' => 'El nom és obligatori.',
                    'lastname.required'  => 'El cognom és obligatori.',
                    'email.required'     => 'L\'email és obligatori.',
                    'email.email'        => 'L\'email no té un format correcte.',
                    'email.unique'       => 'Aquest email ja està registrat.',
                    'dni.required'       => 'El DNI és obligatori.',
                    'dni.unique'         => 'Aquest DNI ja està registrat.',
                    'password.required'  => 'La contrasenya és obligatòria.',
                    'password.min'       => 'La contrasenya ha de tenir almenys 8 caràcters.',
                    'password_confirmation.required' => 'La confirmació de la contrasenya és obligatòria.',
                    'password_confirmation.same' => 'La confirmació de la contrasenya no coincideix amb la contrasenya.',
                ]
            );
            // Creació de l'usuari
            $user = User::create([
                'first_name'        => $validated['firstname'],
                'last_name'         => $validated['lastname'],
                'email'             => $validated['email'],
                'dni'               => $validated['dni'],
                'phone'             => $validated['phone'] ?? null,
                'email_verified_at' => now(),
                'password'          => Hash::make($validated['password']),
                'role_id'           => Role::where('name', 'visitant')->value('id'),
            ]);

            event(new Registered($user));

            $token = $user->createToken('auth_token')->plainTextToken;
            
            return response()->json([
                'access_token' => $token,
                'token_type'   => 'Bearer',
                'user'         => $user
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message'       => 'S\'ha produït un error al tractar les dades',
                'error_details' => $e->getMessage(),
            ], 200);
        }
    }
}