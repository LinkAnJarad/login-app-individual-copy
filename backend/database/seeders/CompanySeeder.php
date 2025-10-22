<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $companies = [
            [
                'name' => 'CyberShield Technologies',
                'code' => 'CYBRSHLD',
                'primary_color' => '#FF6B35',
                'accent_color' => '#C73E1D',
                'logo_url' => null,
            ],
            [
                'name' => 'SecureNet Solutions',
                'code' => 'SECNET',
                'primary_color' => '#0D7377',
                'accent_color' => '#14A085',
                'logo_url' => null,
            ],
            [
                'name' => 'QuantumGuard Corp',
                'code' => 'QGUARD',
                'primary_color' => '#6A0572',
                'accent_color' => '#AB83A1',
                'logo_url' => null,
            ],
            [
                'name' => 'NexusDefense Systems',
                'code' => 'NEXDEF',
                'primary_color' => '#1B263B',
                'accent_color' => '#415A77',
                'logo_url' => null,
            ],
        ];

        foreach ($companies as $company) {
            Company::create($company);
        }
    }
}