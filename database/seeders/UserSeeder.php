<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Category;

use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->value('id');

        // Usuari d'inici
        $user = User::create([
            'first_name'      => 'admin',
            'last_name'  => 'admin',
            'dni'       => '00000000A',
            'email'     => 'admin@fotballib.com',
            'phone'     => '971123456',
            'password'  => Hash::make('12345678'),
            'role_id'   => $adminRole,
        ]);

        // Des d'un arxiu JSON
        $jsonData = file_get_contents(env('APP_TEMP') . "ex2627.json");
        $usuaris = json_decode($jsonData, true);
        $categories = Category::all()->keyBy('name')->toArray();
        try {
            foreach ($usuaris['usuaris']['usuari'] as $usuari) {
                $newUser = User::create([
                    'first_name' => $usuari['first_name'],
                    'last_name'  => $usuari['last_name'],
                    'dni'        => $usuari['dni'],
                    'email'      => $usuari['email'],
                    'phone'      => $usuari['phone'],
                    'password'   => Hash::make($usuari['password']),
                    'role_id'    => $adminRole,
                ]);
                /*foreach ($usuari['categories'] as $index => $categoryName) {
                        $categoryId = Category::where('name', $categoryName)->value('id');
                        $newUser->categories()->attach(
                            
                        ]);
                    } 

                foreach ($usuari['incidents'] as $incident) {
                    $newIncident = Incident::create([
                        'title' => $incident['title'],
                        'description' => $incident['description'],
                        'priority' => $incident['priority'],
                        'category' => Category::where('name',$incident['category'])->value('id'),
                    ]);
                }*/
            }
        } catch (\Exception $e) {
            echo "Error al crear usuaris: " . $e->getMessage();
        }
    }
}
