<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    

    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Permissions
        |--------------------------------------------------------------------------
        */
        $permissions = [

            // --- Gestion utilisateurs ---
            'user.create',
            'user.update',
            'user.delete',
            'user.view',
            'user.assign.role',

            // --- Gestion transactions ---
            'transaction.view.all',
            'transaction.view.own',
            'transaction.refund',
            'transaction.cancel',
            'transaction.export',

            // --- Litiges ---
            'dispute.view',
            'dispute.manage',

            // --- API Keys ---
            'apikey.generate.sandbox',
            'apikey.generate.production',
            'apikey.revoke',
            'apikey.view',

            // --- Webhooks & Callbacks ---
            'webhook.simulate',
            'webhook.configure',

            // --- Configurations système ---
            'system.config.update',
            'system.maintenance.toggle',

            // --- Logs & Monitoring ---
            'logs.view.all',
            'logs.view.api',

            // --- Support utilisateur ---
            'support.reset.password',
            'support.update.basic.info',
        ];

        foreach ($permissions as $p) {
            Permission::firstOrCreate(['name' => $p]);
        }

        /*
        |--------------------------------------------------------------------------
        | 2. Rôles
        |--------------------------------------------------------------------------
        */
        $admin = Role::firstOrCreate(['name' => 'ADMIN']);
        $developer = Role::firstOrCreate(['name' => 'DEVELOPPER']);
        $support = Role::firstOrCreate(['name' => 'SUPPORT']);

        /*
        |--------------------------------------------------------------------------
        | 3. Permissions PAR RÔLE
        |--------------------------------------------------------------------------
        */

        // ADMIN : accès complet
        $admin->syncPermissions(Permission::all());

        // DEVELOPPER : accès API + sandbox + lecture uniquement
        $developer->syncPermissions([
            'apikey.generate.sandbox',
            'apikey.generate.production',
            'apikey.revoke',
            'apikey.view',

            'webhook.simulate',
            'webhook.configure',

            'transaction.view.own',
            'logs.view.api',

            'user.view',
        ]);

        // SUPPORT : gestion client & litiges
        $support->syncPermissions([
            'user.view',
            'support.update.basic.info',
            'support.reset.password',

            'transaction.view.all',
            'transaction.cancel',
            'transaction.export',

            'dispute.view',
            'dispute.manage',

            'logs.view.api',
        ]);
    }
}
