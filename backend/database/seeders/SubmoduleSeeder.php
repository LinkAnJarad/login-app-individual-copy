<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Submodule;
use Illuminate\Database\Seeder;

class SubmoduleSeeder extends Seeder
{
    public function run(): void
    {
        $modules = Module::all();

        $submodules = [
            // Real-time Monitoring submodules
            ['module' => 'RT_MONITOR', 'name' => 'Live Dashboard', 'code' => 'LIVE_DASH', 'route' => '/soc/dashboard'],
            ['module' => 'RT_MONITOR', 'name' => 'Network Traffic Analysis', 'code' => 'NET_TRAFFIC', 'route' => '/soc/network-analysis'],
            ['module' => 'RT_MONITOR', 'name' => 'Log Analysis', 'code' => 'LOG_ANALYSIS', 'route' => '/soc/logs'],

            // Alert Management submodules
            ['module' => 'ALERT_MGMT', 'name' => 'View Security Alerts', 'code' => 'VIEW_ALERTS', 'route' => '/soc/alerts'],
            ['module' => 'ALERT_MGMT', 'name' => 'Create Alert Rules', 'code' => 'CREATE_RULES', 'route' => '/soc/alerts/rules'],
            ['module' => 'ALERT_MGMT', 'name' => 'Alert Triage', 'code' => 'ALERT_TRIAGE', 'route' => '/soc/alerts/triage'],

            // Asset Inventory submodules
            ['module' => 'ASSET_INV', 'name' => 'View Assets', 'code' => 'VIEW_ASSETS', 'route' => '/soc/assets'],
            ['module' => 'ASSET_INV', 'name' => 'Asset Discovery', 'code' => 'ASSET_DISC', 'route' => '/soc/assets/discovery'],
            ['module' => 'ASSET_INV', 'name' => 'Asset Classification', 'code' => 'ASSET_CLASS', 'route' => '/soc/assets/classification'],

            // Threat Feeds submodules
            ['module' => 'THREAT_FEEDS', 'name' => 'Manage Feed Sources', 'code' => 'MANAGE_FEEDS', 'route' => '/tip/feeds'],
            ['module' => 'THREAT_FEEDS', 'name' => 'OSINT Collection', 'code' => 'OSINT_COLLECT', 'route' => '/tip/osint'],
            ['module' => 'THREAT_FEEDS', 'name' => 'Dark Web Monitoring', 'code' => 'DARK_WEB', 'route' => '/tip/darkweb'],

            // IOC Management submodules
            ['module' => 'IOC_MGMT', 'name' => 'IOC Database', 'code' => 'IOC_DB', 'route' => '/tip/ioc'],
            ['module' => 'IOC_MGMT', 'name' => 'IOC Analysis', 'code' => 'IOC_ANALYSIS', 'route' => '/tip/ioc/analysis'],
            ['module' => 'IOC_MGMT', 'name' => 'Threat Attribution', 'code' => 'THREAT_ATTR', 'route' => '/tip/attribution'],

            // Threat Hunting submodules
            ['module' => 'THREAT_HUNT', 'name' => 'Hunt Campaigns', 'code' => 'HUNT_CAMPAIGNS', 'route' => '/tip/hunting'],
            ['module' => 'THREAT_HUNT', 'name' => 'Behavioral Analysis', 'code' => 'BEHAVIOR_ANAL', 'route' => '/tip/behavioral'],
            ['module' => 'THREAT_HUNT', 'name' => 'Advanced Queries', 'code' => 'ADV_QUERIES', 'route' => '/tip/queries'],

            // Incident Tracking submodules
            ['module' => 'INC_TRACK', 'name' => 'Incident Dashboard', 'code' => 'INC_DASH', 'route' => '/irm/incidents'],
            ['module' => 'INC_TRACK', 'name' => 'Create Incident', 'code' => 'CREATE_INC', 'route' => '/irm/incidents/create'],
            ['module' => 'INC_TRACK', 'name' => 'Incident Timeline', 'code' => 'INC_TIMELINE', 'route' => '/irm/timeline'],

            // Forensic Analysis submodules
            ['module' => 'FORENSICS', 'name' => 'Digital Evidence', 'code' => 'DIGITAL_EVID', 'route' => '/irm/forensics/evidence'],
            ['module' => 'FORENSICS', 'name' => 'Memory Analysis', 'code' => 'MEM_ANALYSIS', 'route' => '/irm/forensics/memory'],
            ['module' => 'FORENSICS', 'name' => 'Malware Analysis', 'code' => 'MALWARE_ANAL', 'route' => '/irm/forensics/malware'],

            // Breach Response submodules
            ['module' => 'BREACH_RESP', 'name' => 'Containment Procedures', 'code' => 'CONTAINMENT', 'route' => '/irm/breach/containment'],
            ['module' => 'BREACH_RESP', 'name' => 'Communication Plans', 'code' => 'COMM_PLANS', 'route' => '/irm/breach/communication'],
            ['module' => 'BREACH_RESP', 'name' => 'Recovery Operations', 'code' => 'RECOVERY_OPS', 'route' => '/irm/breach/recovery'],

            // Vulnerability Scanning submodules
            ['module' => 'VULN_SCAN', 'name' => 'Network Scanning', 'code' => 'NET_SCAN', 'route' => '/vuln/scanning/network'],
            ['module' => 'VULN_SCAN', 'name' => 'Web Application Scanning', 'code' => 'WEB_SCAN', 'route' => '/vuln/scanning/webapp'],
            ['module' => 'VULN_SCAN', 'name' => 'Database Scanning', 'code' => 'DB_SCAN', 'route' => '/vuln/scanning/database'],

            // Penetration Testing submodules
            ['module' => 'PEN_TEST', 'name' => 'Test Planning', 'code' => 'TEST_PLAN', 'route' => '/vuln/pentest/planning'],
            ['module' => 'PEN_TEST', 'name' => 'Exploitation Framework', 'code' => 'EXPLOIT_FW', 'route' => '/vuln/pentest/exploit'],
            ['module' => 'PEN_TEST', 'name' => 'Social Engineering', 'code' => 'SOCIAL_ENG', 'route' => '/vuln/pentest/social'],

            // Risk Assessment submodules
            ['module' => 'RISK_ASSESS', 'name' => 'Risk Matrix', 'code' => 'RISK_MATRIX', 'route' => '/vuln/risk/matrix'],
            ['module' => 'RISK_ASSESS', 'name' => 'Business Impact', 'code' => 'BIZ_IMPACT', 'route' => '/vuln/risk/impact'],
            ['module' => 'RISK_ASSESS', 'name' => 'Remediation Tracking', 'code' => 'REMEDIATION', 'route' => '/vuln/risk/remediation'],

            // Policy Management submodules
            ['module' => 'POLICY_MGMT', 'name' => 'Security Policies', 'code' => 'SEC_POLICIES', 'route' => '/audit/policies'],
            ['module' => 'POLICY_MGMT', 'name' => 'Procedure Documentation', 'code' => 'PROCEDURES', 'route' => '/audit/procedures'],
            ['module' => 'POLICY_MGMT', 'name' => 'Training Materials', 'code' => 'TRAINING', 'route' => '/audit/training'],

            // Compliance Monitoring submodules
            ['module' => 'COMPLIANCE', 'name' => 'GDPR Compliance', 'code' => 'GDPR_COMP', 'route' => '/audit/compliance/gdpr'],
            ['module' => 'COMPLIANCE', 'name' => 'SOX Compliance', 'code' => 'SOX_COMP', 'route' => '/audit/compliance/sox'],
            ['module' => 'COMPLIANCE', 'name' => 'ISO 27001', 'code' => 'ISO_COMP', 'route' => '/audit/compliance/iso27001'],
        ];

        foreach ($submodules as $submoduleData) {
            $module = $modules->where('code', $submoduleData['module'])->first();
            if ($module) {
                Submodule::create([
                    'module_id' => $module->id,
                    'name' => $submoduleData['name'],
                    'code' => $submoduleData['code'],
                    'route' => $submoduleData['route'],
                ]);
            }
        }
    }
}