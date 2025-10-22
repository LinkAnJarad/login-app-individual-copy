<?php

namespace Database\Seeders;

use App\Models\System;
use Illuminate\Database\Seeder;

class SystemSeeder extends Seeder
{
    public function run(): void
    {
        $systems = [
            [
                'name' => 'Security Operations Center',
                'code' => 'SOC',
            ],
            [
                'name' => 'Threat Intelligence Platform',
                'code' => 'TIP',
            ],
            [
                'name' => 'Incident Response Management',
                'code' => 'IRM',
            ],
            [
                'name' => 'Vulnerability Assessment',
                'code' => 'VULN',
            ],
            [
                'name' => 'Compliance & Audit',
                'code' => 'AUDIT',
            ],
        ];

        foreach ($systems as $system) {
            System::create($system);
        }
    }
}