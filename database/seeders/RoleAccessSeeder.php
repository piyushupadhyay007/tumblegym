<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RoleAccess;

class RoleAccessSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            'admin' => [
                'dashboard','members','staff','invoices','lead','packages',
                'franchise','birthday','collection_report','balance_report',
                'balance_sheet_report','sales_report','package_type','days',
                'time','payment_modes','settings',
            ],
            'franchise' => [
                'dashboard','members','staff','invoice','lead','packages',
                'collection_report','balance_report','balance_sheet_report',
                'sales_report','package_type','days','time','payment_modes',
            ],
            'lead' => ['lead'],
            'executive' => ['lead','staff','members','birthday'],
            'staff' => ['lead','staff'],
        ];

        foreach ($roles as $role => $menus) {
            RoleAccess::updateOrCreate(
                ['role' => $role],
                ['menus' => $menus]
            );
        }
    }
}
