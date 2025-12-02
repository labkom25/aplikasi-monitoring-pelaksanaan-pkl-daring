<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $adminRole = Role::create(['name' => 'Admin']);
        $adminRplRole = Role::create(['name' => 'RPL']);
        $adminTkroRole = Role::create(['name' => 'TKRO']);
        $adminTitlRole = Role::create(['name' => 'TITL']);
        $adminAklRole = Role::create(['name' => 'AKL']);
        $adminOtkpRole = Role::create(['name' => 'OTKP']);
        $adminTbsmRole = Role::create(['name' => 'TBSM']);

        Role::create(['name' => 'Mentor']);

        $adminPermissions = ['create', 'read', 'update', 'delete'];
        foreach ($adminPermissions as $ap) {
            $permission = Permission::create(['name' => $ap]);

            $adminRplRole->givePermissionTo($ap);
            $adminTkroRole->givePermissionTo($ap);
            $adminTitlRole->givePermissionTo($ap);
            $adminAklRole->givePermissionTo($ap);
            $adminOtkpRole->givePermissionTo($ap);
            $adminTbsmRole->givePermissionTo($ap);
        }

        $adminUser = User::create([
            'name' => 'Admin',
            'username' => 'admin123',
            'password' => Hash::make('asdasd'),
        ]);
        $adminUser->assignRole($adminRole);

        $adminRplUser = User::create([
            'name' => 'Admin RPL',
            'username' => 'rplsmkn4kng',
            'password' => Hash::make('rplsmkn4kng'),
        ]);
        $adminRplUser->assignRole($adminRplRole);

        $adminTkroUser = User::create([
            'name' => 'Admin TKRO',
            'username' => 'tkrosmkn4kng',
            'password' => Hash::make('tkrosmkn4kng'),
        ]);
        $adminTkroUser->assignRole($adminTkroRole);

        $adminTitlUser = User::create([
            'name' => 'Admin TITL',
            'username' => 'titlsmkn4kng',
            'password' => Hash::make('titlsmkn4kng'),
        ]);
        $adminTitlUser->assignRole($adminTitlRole);

        $adminAklUser = User::create([
            'name' => 'Admin AKL',
            'username' => 'aklsmkn4kng',
            'password' => Hash::make('aklsmkn4kng'),
        ]);
        $adminAklUser->assignRole($adminAklRole);

        $adminOtkpUser = User::create([
            'name' => 'Admin OTKP',
            'username' => 'otkpsmkn4kng',
            'password' => Hash::make('otkpsmkn4kng'),
        ]);
        $adminOtkpUser->assignRole($adminOtkpRole);

        $adminTbsmUser = User::create([
            'name' => 'Admin TBSM',
            'username' => 'tbsmsmkn4kng',
            'password' => Hash::make('tbsmsmkn4kng'),
        ]);
        $adminTbsmUser->assignRole($adminTbsmRole);
    }
}
