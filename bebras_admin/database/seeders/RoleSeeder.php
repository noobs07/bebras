<?php
namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $biroRole  = Role::firstOrCreate(['name' => 'biro']);
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $userRole  = Role::firstOrCreate(['name' => 'user']);

        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $dummyUsers = [
            [
                'email'    => 'admin@example.com',
                'name'     => 'Admin',
                'username' => 'admin',
                'role'     => $adminRole,
            ],
            [
                'email'    => 'user@example.com',
                'name'     => 'User 1',
                'username' => 'user_1',
                'role'     => $userRole,
            ],
            [
                'email'    => 'biro@example.com',
                'name'     => 'Biro 1',
                'username' => 'biro_1',
                'role'     => $biroRole,
            ],
        ];

        foreach ($dummyUsers as $dummy) {
            $user = User::firstOrCreate(
                ['email' => $dummy['email']],
                [
                    'name'     => $dummy['name'],
                    'username' => $dummy['username'],
                    'password' => Hash::make('password'),
                ]
            );
            $user->roles()->syncWithoutDetaching([$dummy['role']->id]);
        }
    }
}
