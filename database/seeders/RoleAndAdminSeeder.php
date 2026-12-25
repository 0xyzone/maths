<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleAndAdminSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminRole = Role::firstOrCreate([
            'name' => 'super_admin',
            'guard_name' => 'web',
        ]);

        $adminRole = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $securityRole = Role::firstOrCreate([
            'name' => 'security',
            'guard_name' => 'web',
        ]);

        foreach ([
            'ViewAny:Event',
            'View:Event',
            'Create:Event',
            'Update:Event',
            'Delete:Event',
            'DeleteAny:Event',
            'ForceDelete:Event',
            'ForceDeleteAny:Event',
            'Restore:Event',
            'RestoreAny:Event',
            'Replicate:Event',
            'Reorder:Event',
            'ViewAny:PaymentMethod',
            'View:PaymentMethod',
            'Create:PaymentMethod',
            'Update:PaymentMethod',
            'Delete:PaymentMethod',
            'DeleteAny:PaymentMethod',
            'ForceDelete:PaymentMethod',
            'ForceDeleteAny:PaymentMethod',
            'Restore:PaymentMethod',
            'RestoreAny:PaymentMethod',
            'Replicate:PaymentMethod',
            'Reorder:PaymentMethod',
            'ViewAny:TicketType',
            'View:TicketType',
            'Create:TicketType',
            'Update:TicketType',
            'Delete:TicketType',
            'DeleteAny:TicketType',
            'ForceDelete:TicketType',
            'ForceDeleteAny:TicketType',
            'Restore:TicketType',
            'RestoreAny:TicketType',
            'Replicate:TicketType',
            'Reorder:TicketType',
            'View:TicketScanner',
        ] as $permissionName) {
            Permission::firstOrCreate([
                'name' => $permissionName,
                'guard_name' => 'web',
            ]);
        }

        $allPermissions = Permission::query()
            ->where('guard_name', 'web')
            ->pluck('name');

        if ($allPermissions->isNotEmpty()) {
            $superAdminRole->syncPermissions($allPermissions);
            $adminRole->syncPermissions(
                $allPermissions->reject(fn (string $name): bool => str_contains($name, ':Role'))
            );
        }

        $securityRole->syncPermissions(['View:TicketScanner']);

        if (app()->environment(['local', 'testing'])) {
            $superAdmin = User::firstOrCreate(
                ['email' => 'admin@maths.local'],
                [
                    'name' => 'Super Admin',
                    'password' => 'password',
                ],
            );

            $superAdmin->syncRoles([$superAdminRole]);
        }
    }
}
