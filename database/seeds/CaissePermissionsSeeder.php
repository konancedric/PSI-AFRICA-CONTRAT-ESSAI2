<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CaissePermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Créer les permissions pour le module Caisse
        $permissions = [
            // Permissions de visualisation
            ['name' => 'view_caisse', 'guard_name' => 'web'],
            ['name' => 'view_caisse_dashboard', 'guard_name' => 'web'],
            ['name' => 'view_caisse_entrees', 'guard_name' => 'web'],
            ['name' => 'view_caisse_sorties', 'guard_name' => 'web'],
            ['name' => 'view_caisse_clotures', 'guard_name' => 'web'],
            ['name' => 'view_caisse_audit', 'guard_name' => 'web'],

            // Permissions de création
            ['name' => 'create_caisse_entree', 'guard_name' => 'web'],
            ['name' => 'create_caisse_sortie', 'guard_name' => 'web'],
            ['name' => 'create_caisse_cloture', 'guard_name' => 'web'],

            // Permissions de modification
            ['name' => 'edit_caisse_entree', 'guard_name' => 'web'],
            ['name' => 'edit_caisse_sortie', 'guard_name' => 'web'],

            // Permissions de suppression
            ['name' => 'delete_caisse_entree', 'guard_name' => 'web'],
            ['name' => 'delete_caisse_sortie', 'guard_name' => 'web'],

            // Permission de gestion complète
            ['name' => 'manage_caisse', 'guard_name' => 'web'],

            // Permissions d'export
            ['name' => 'export_caisse', 'guard_name' => 'web'],
        ];

        foreach ($permissions as $permission) {
            \Spatie\Permission\Models\Permission::firstOrCreate(
                ['name' => $permission['name'], 'guard_name' => $permission['guard_name']]
            );
        }

        // Attribuer les permissions au rôle Super Admin
        $superAdminRole = \Spatie\Permission\Models\Role::where('name', 'Super Admin')->first();
        if ($superAdminRole) {
            $permissionNames = array_column($permissions, 'name');
            $superAdminRole->givePermissionTo($permissionNames);

            echo "✅ Permissions de caisse créées et attribuées au Super Admin\n";
        }

        // Optionnel: Créer un rôle spécifique pour le caissier
        $caissierRole = \Spatie\Permission\Models\Role::firstOrCreate([
            'name' => 'Caissier',
            'guard_name' => 'web'
        ]);

        // Attribuer les permissions nécessaires au caissier
        $caissierPermissions = [
            'view_caisse',
            'view_caisse_dashboard',
            'view_caisse_entrees',
            'view_caisse_sorties',
            'create_caisse_entree',
            'create_caisse_sortie',
            'edit_caisse_entree',
            'edit_caisse_sortie',
        ];

        $caissierRole->givePermissionTo($caissierPermissions);

        echo "✅ Rôle Caissier créé avec les permissions de base\n";
    }
}
