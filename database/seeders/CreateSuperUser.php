<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;


class CreateSuperUser extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //title_id
        $user = User::create([
            'first_name' => 'Fred',
            'last_name'  => 'Ssenyondo',
            'phone'      => '+256750531168',
            'date_of_birth'      => '1999-09-08',
            'email'      => 'ssenyondofred4@gmail.com',
            'password'   => bcrypt('fredug'),
            'title_id'   => 2,
            'gender'     => 'Male'
          ]);

          $user2 = User::create([
            'first_name' => 'Emma',
            'last_name'  => 'Nuela',
            'phone'      => '+256760405817',
            'date_of_birth'      => '1999-09-08',
            'email'      => 'emma12@gmail.com ',
            'password'   => bcrypt('emma12'),
            'title_id'   => 2,
            'gender'     => 'Female'
          ]);


        $role = Role::create(['name' => 'Admin']);
        $user->assignRole([$role->id]);
        $user2->assignRole([$role->id]);
        $permissions = Permission::pluck('id')->all();
        $role->syncPermissions($permissions);

    }
}
