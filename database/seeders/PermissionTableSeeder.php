<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;


class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $permissions = [
            'show-users',
            'create-users',
            'edit-users',
            'delete-users',
            'create-roles',
            'delete-roles',
            'edit-roles',
            'show-roles',
            'create-permissions',
            'delete-permissions',
            'edit-permissions',
            'show-permissions',
            'control-permissions',

            'show-property-types',
            'create-property-types',
            'edit-property-types',
            'delete-property-types',

            'show-amenities',
            'create-amenities',
            'edit-amenities',
            'delete-amenities',

            'show-properties',
            'create-properties',
            'edit-properties'

           
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

            $root = Role::findOrFail(1);
         $permissions = Permission::pluck('id')->all();
         $root->syncPermissions($permissions);

    }
}
