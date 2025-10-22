<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\System;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    public function run(): void
    {
        $socSystem = System::where('code', 'SOC')->first();
        $tipSystem = System::where('code', 'TIP')->first();
        $irmSystem = System::where('code', 'IRM')->first();
        $vulnSystem = System::where('code', 'VULN')->first();
        $auditSystem = System::where('code', 'AUDIT')->first();

        $modules = [
            // Security Operations Center Modules
            [
                'system_id' => $socSystem->id,
                'name' => 'Real-time Monitoring',
                'code' => 'RT_MONITOR',
                'icon' => 'activity',
            ],
            [
                'system_id' => $socSystem->id,
                'name' => 'Alert Management',
                'code' => 'ALERT_MGMT',
                'icon' => 'alert-triangle',
            ],
            [
                'system_id' => $socSystem->id,
                'name' => 'Asset Inventory',
                'code' => 'ASSET_INV',
                'icon' => 'server',
            ],

            // Threat Intelligence Platform Modules
            [
                'system_id' => $tipSystem->id,
                'name' => 'Threat Feeds',
                'code' => 'THREAT_FEEDS',
                'icon' => 'rss',
            ],
            [
                'system_id' => $tipSystem->id,
                'name' => 'IOC Management',
                'code' => 'IOC_MGMT',
                'icon' => 'search',
            ],
            [
                'system_id' => $tipSystem->id,
                'name' => 'Threat Hunting',
                'code' => 'THREAT_HUNT',
                'icon' => 'crosshair',
            ],

            // Incident Response Management Modules
            [
                'system_id' => $irmSystem->id,
                'name' => 'Incident Tracking',
                'code' => 'INC_TRACK',
                'icon' => 'file-text',
            ],
            [
                'system_id' => $irmSystem->id,
                'name' => 'Forensic Analysis',
                'code' => 'FORENSICS',
                'icon' => 'microscope',
            ],
            [
                'system_id' => $irmSystem->id,
                'name' => 'Breach Response',
                'code' => 'BREACH_RESP',
                'icon' => 'shield-off',
            ],

            // Vulnerability Assessment Modules
            [
                'system_id' => $vulnSystem->id,
                'name' => 'Vulnerability Scanning',
                'code' => 'VULN_SCAN',
                'icon' => 'scan',
            ],
            [
                'system_id' => $vulnSystem->id,
                'name' => 'Penetration Testing',
                'code' => 'PEN_TEST',
                'icon' => 'key',
            ],
            [
                'system_id' => $vulnSystem->id,
                'name' => 'Risk Assessment',
                'code' => 'RISK_ASSESS',
                'icon' => 'bar-chart',
            ],

            // Compliance & Audit Modules
            [
                'system_id' => $auditSystem->id,
                'name' => 'Policy Management',
                'code' => 'POLICY_MGMT',
                'icon' => 'book',
            ],
            [
                'system_id' => $auditSystem->id,
                'name' => 'Compliance Monitoring',
                'code' => 'COMPLIANCE',
                'icon' => 'check-circle',
            ],
        ];

        foreach ($modules as $module) {
            Module::create($module);
        }
    }
}