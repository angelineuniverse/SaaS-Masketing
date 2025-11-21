<?php

namespace Modules\Master\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterMenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('m_menu_tabs')->insert(array(
            [
                'name' => 'Dashboard',
                'route' => '/dashboard',
                'icon' =>  'home',
                'parent_id' =>  0,
                'order' => 1
            ],
            [
                'name' => 'Master',
                'route' => '/master',
                'icon' =>  'menu',
                'parent_id' =>  0,
                'order' => 2
            ],
            [
                'name' => 'Pengguna',
                'route' => '/pengguna',
                'parent_id' =>  2,
                'icon' =>  'profile',
                'order' => 1
            ],
            [
                'name' => 'Role',
                'route' => '/roles',
                'parent_id' =>  2,
                'icon' =>  'guard',
                'order' => 2
            ],
            [
                'name' => 'Permission',
                'route' => '/permission',
                'parent_id' =>  2,
                'icon' =>  'security',
                'order' => 3
            ],
            [
                'name' => 'Logout',
                'route' => '/login',
                'parent_id' =>  0,
                'icon' =>  'logout',
                'order' => 99
            ],
        ));
    }
}
