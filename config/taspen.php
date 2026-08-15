<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Repair Approval Threshold (IDR)
    |--------------------------------------------------------------------------
    | Repair requests with estimated_cost above this value require approval
    | from Kepala Cabang before they can be processed.
    */
    'approval_threshold' => (int) env('TASPEN_APPROVAL_THRESHOLD', 5000000),

    /*
    |--------------------------------------------------------------------------
    | Maintenance Early Warning (Days)
    |--------------------------------------------------------------------------
    | How many days before next_service_date to send the warning notification.
    */
    'maintenance_warning_days' => (int) env('TASPEN_MAINTENANCE_WARNING_DAYS', 7),

    /*
    |--------------------------------------------------------------------------
    | Vehicle Distance Warning Buffer (KM)
    |--------------------------------------------------------------------------
    | Warn when odometer is within X km of next service milestone.
    */
    'vehicle_warning_km' => (int) env('TASPEN_VEHICLE_WARNING_KM', 500),

    /*
    |--------------------------------------------------------------------------
    | Asset Code Prefixes by Category Slug
    |--------------------------------------------------------------------------
    */
    'asset_code_prefixes' => [
        'gedung-kantor'    => 'GDK',
        'rumah-dinas'      => 'RMD',
        'kendaraan-kantor' => 'KDR',
        'inventaris-it'    => 'INV',
    ],
];
