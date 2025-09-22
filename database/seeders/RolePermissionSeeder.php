<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Resettiamo la cache dei permessi
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Creiamo i permessi
        $permissions = [
            // Gestione corsi
            'view courses',
            'create courses',
            'edit courses',
            'delete courses',
            'publish courses',

            // Gestione pacchetti SCORM
            'view scorm packages',
            'upload scorm packages',
            'edit scorm packages',
            'delete scorm packages',

            // Gestione utenti
            'view users',
            'create users',
            'edit users',
            'delete users',
            'assign roles',

            // Iscrizioni
            'enroll users',
            'view enrollments',
            'manage enrollments',

            // Tracking e reports
            'view tracking data',
            'view reports',
            'export data',

            // Amministrazione
            'access admin panel',
            'manage system settings',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Creiamo i ruoli
        $adminRole = Role::create(['name' => 'admin']);
        $instructorRole = Role::create(['name' => 'instructor']);
        $studentRole = Role::create(['name' => 'student']);

        // Assegniamo tutti i permessi all'admin
        $adminRole->givePermissionTo(Permission::all());

        // Permessi per gli istruttori
        $instructorRole->givePermissionTo([
            'view courses',
            'create courses',
            'edit courses',
            'publish courses',
            'view scorm packages',
            'upload scorm packages',
            'edit scorm packages',
            'enroll users',
            'view enrollments',
            'manage enrollments',
            'view tracking data',
            'view reports',
            'export data',
        ]);

        // Permessi per gli studenti
        $studentRole->givePermissionTo([
            'view courses',
            'view scorm packages',
            'view enrollments',
        ]);
    }
}
