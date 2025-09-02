<?php
return [

    'admin' => [
        'dashboard',
        'members',
        'staff',
        'invoice',
        'leads',
        'packages',
        'franchise',
        'birthdays',
        'collection_report',
        'balance_report',
        'balance_sheet_report',
        'sales_report',
        'settings',
    ],

    'franchise' => [
        'dashboard',
        'members',
        'staff',
        'invoice',
        'leads',
        'packages',
        // 'franchise',
        'collection_report',
        'balance_report',
        'balance_sheet_report',
        'sales_report',
        'settings',
        // 'birthdays' excluded
    ],

    'lead' => [
        'leads',
    ],

    'executive' => [
        'leads',
        'staff',
        'members',
        'birthdays',
    ],

    'staff' => [
        'leads',
        'staff',
    ],

];
?>