<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $admin = Role::query()->firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $penulis = Role::query()->firstOrCreate([
            'name' => 'penulis',
            'guard_name' => 'web',
        ]);

        $pembaca = Role::query()->firstOrCreate([
            'name' => 'pembaca',
            'guard_name' => 'web',
        ]);

        $allPermissions = Permission::query()
            ->where('guard_name', 'web')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Helper permission matcher
        |--------------------------------------------------------------------------
        */

        $matchPermissions = function (array $resources, array $actions) use ($allPermissions) {
            return $allPermissions->filter(function (Permission $permission) use ($resources, $actions) {
                $permissionName = Str::lower($permission->name);

                $matchResource = collect($resources)->contains(function (string $resource) use ($permissionName) {
                    return Str::contains($permissionName, Str::lower($resource));
                });

                $matchAction = collect($actions)->contains(function (string $action) use ($permissionName) {
                    return Str::contains($permissionName, Str::lower($action));
                });

                return $matchResource && $matchAction;
            });
        };

        /*
        |--------------------------------------------------------------------------
        | Admin
        |--------------------------------------------------------------------------
        | Admin boleh kelola konten utama.
        */

        $adminPermissions = collect()
            ->merge($matchPermissions(
                ['article', 'artikel'],
                ['view_any', 'view any', 'view', 'create', 'update', 'delete']
            ))
            ->merge($matchPermissions(
                ['category', 'kategori'],
                ['view_any', 'view any', 'view', 'create', 'update', 'delete']
            ))
            ->merge($matchPermissions(
                ['tag'],
                ['view_any', 'view any', 'view', 'create', 'update', 'delete']
            ))
            ->merge($matchPermissions(
                ['comment', 'komentar'],
                ['view_any', 'view any', 'view', 'create', 'update', 'delete']
            ))
            ->merge($matchPermissions(
                ['user'],
                ['view_any', 'view any', 'view', 'create', 'update', 'delete']
            ))
            ->merge($matchPermissions(
                ['role'],
                ['view_any', 'view any', 'view']
            ))
            ->merge($matchPermissions(
                ['activity'],
                ['view_any', 'view any', 'view']
            ))
            ->unique('id')
            ->values();

        $admin->syncPermissions($adminPermissions);

        /*
        |--------------------------------------------------------------------------
        | Penulis
        |--------------------------------------------------------------------------
        | Penulis bisa membuat dan mengubah artikel, lihat kategori/tag/komentar.
        */

        $penulisPermissions = collect()
            ->merge($matchPermissions(
                ['article', 'artikel'],
                ['view_any', 'view any', 'view', 'create', 'update']
            ))
            ->merge($matchPermissions(
                ['category', 'kategori'],
                ['view_any', 'view any', 'view']
            ))
            ->merge($matchPermissions(
                ['tag'],
                ['view_any', 'view any', 'view', 'create']
            ))
            ->merge($matchPermissions(
                ['comment', 'komentar'],
                ['view_any', 'view any', 'view']
            ))
            ->unique('id')
            ->values();

        $penulis->syncPermissions($penulisPermissions);

        /*
        |--------------------------------------------------------------------------
        | Pembaca
        |--------------------------------------------------------------------------
        | Pembaca hanya frontend, tidak perlu permission admin.
        */

        $pembaca->syncPermissions([]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
