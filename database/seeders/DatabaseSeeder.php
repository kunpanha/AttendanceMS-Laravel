<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Hash;
use Spatie\Permission\Traits\HasRoles;
use DB;
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $user= User::create([
            'name' => 'Kun Panha',
            'email' => 'kunpanha11@gmail.com',
            'password' => Hash::make('12345678'),
        ]);
        $role = Role::create([
            'slug' => 'kunpanha',
            'name' => 'Adminstrator',
        ]);
        $user->roles()->sync($role->id);
    }
}
