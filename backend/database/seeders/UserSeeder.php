<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $companies = Company::all();

        $users = [
            // CyberShield Technologies users
            [
                'username' => 'admin',
                'email' => 'admin@cybershield.tech',
                'password' => Hash::make('SecureP@ss2024!'),
                'full_name' => 'Alexander Kane',
                'company_id' => $companies->where('code', 'CYBRSHLD')->first()->id,
                'is_active' => true,
            ],
            [
                'username' => 'soc_analyst',
                'email' => 'maya.chen@cybershield.tech',
                'password' => Hash::make('SecureP@ss2024!'),
                'full_name' => 'Maya Chen',
                'company_id' => $companies->where('code', 'CYBRSHLD')->first()->id,
                'is_active' => true,
            ],
            [
                'username' => 'threat_hunter',
                'email' => 'dmitri.volkov@cybershield.tech',
                'password' => Hash::make('SecureP@ss2024!'),
                'full_name' => 'Dmitri Volkov',
                'company_id' => $companies->where('code', 'CYBRSHLD')->first()->id,
                'is_active' => true,
            ],
            [
                'username' => 'incident_lead',
                'email' => 'sarah.martinez@cybershield.tech',
                'password' => Hash::make('SecureP@ss2024!'),
                'full_name' => 'Sarah Martinez',
                'company_id' => $companies->where('code', 'CYBRSHLD')->first()->id,
                'is_active' => true,
            ],

            // SecureNet Solutions users
            [
                'username' => 'secnet_admin',
                'email' => 'admin@securenet.com',
                'password' => Hash::make('SecureP@ss2024!'),
                'full_name' => 'Marcus Thompson',
                'company_id' => $companies->where('code', 'SECNET')->first()->id,
                'is_active' => true,
            ],
            [
                'username' => 'pentest_lead',
                'email' => 'zara.hassan@securenet.com',
                'password' => Hash::make('SecureP@ss2024!'),
                'full_name' => 'Zara Hassan',
                'company_id' => $companies->where('code', 'SECNET')->first()->id,
                'is_active' => true,
            ],
            [
                'username' => 'vuln_analyst',
                'email' => 'ethan.wright@securenet.com',
                'password' => Hash::make('SecureP@ss2024!'),
                'full_name' => 'Ethan Wright',
                'company_id' => $companies->where('code', 'SECNET')->first()->id,
                'is_active' => true,
            ],

            // QuantumGuard Corp users
            [
                'username' => 'quantum_admin',
                'email' => 'admin@quantumguard.corp',
                'password' => Hash::make('SecureP@ss2024!'),
                'full_name' => 'Dr. Aisha Patel',
                'company_id' => $companies->where('code', 'QGUARD')->first()->id,
                'is_active' => true,
            ],
            [
                'username' => 'forensics_expert',
                'email' => 'kai.nakamura@quantumguard.corp',
                'password' => Hash::make('SecureP@ss2024!'),
                'full_name' => 'Kai Nakamura',
                'company_id' => $companies->where('code', 'QGUARD')->first()->id,
                'is_active' => true,
            ],
            [
                'username' => 'compliance_officer',
                'email' => 'elena.rodriguez@quantumguard.corp',
                'password' => Hash::make('SecureP@ss2024!'),
                'full_name' => 'Elena Rodriguez',
                'company_id' => $companies->where('code', 'QGUARD')->first()->id,
                'is_active' => true,
            ],

            // NexusDefense Systems users
            [
                'username' => 'nexus_admin',
                'email' => 'admin@nexusdefense.sys',
                'password' => Hash::make('SecureP@ss2024!'),
                'full_name' => 'Commander Riley Black',
                'company_id' => $companies->where('code', 'NEXDEF')->first()->id,
                'is_active' => true,
            ],
            [
                'username' => 'dark_web_analyst',
                'email' => 'phoenix.grey@nexusdefense.sys',
                'password' => Hash::make('SecureP@ss2024!'),
                'full_name' => 'Phoenix Grey',
                'company_id' => $companies->where('code', 'NEXDEF')->first()->id,
                'is_active' => true,
            ],
            [
                'username' => 'crypto_specialist',
                'email' => 'jade.sterling@nexusdefense.sys',
                'password' => Hash::make('SecureP@ss2024!'),
                'full_name' => 'Jade Sterling',
                'company_id' => $companies->where('code', 'NEXDEF')->first()->id,
                'is_active' => true,
            ],
        ];

        foreach ($users as $userData) {
            User::create($userData);
        }
    }
}