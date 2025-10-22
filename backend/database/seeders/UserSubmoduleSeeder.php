<?php

namespace Database\Seeders;

use App\Models\Submodule;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSubmoduleSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $submodules = Submodule::all();

        // Admin users get all permissions
        $adminUsers = $users->whereIn('username', [
            'admin', 'secnet_admin', 'quantum_admin', 'nexus_admin'
        ]);
        
        foreach ($adminUsers as $admin) {
            foreach ($submodules as $submodule) {
                $admin->submodules()->attach($submodule->id, [
                    'granted_at' => now(),
                    'created_by' => 1,
                ]);
            }
        }

        // SOC Analysts - monitoring and alert management
        $socAnalysts = $users->whereIn('username', ['soc_analyst']);
        foreach ($socAnalysts as $analyst) {
            $socSubmodules = $submodules->whereIn('code', [
                'LIVE_DASH', 'NET_TRAFFIC', 'LOG_ANALYSIS', 'VIEW_ALERTS', 
                'ALERT_TRIAGE', 'VIEW_ASSETS', 'INC_DASH', 'CREATE_INC'
            ]);
            
            foreach ($socSubmodules as $submodule) {
                $analyst->submodules()->attach($submodule->id, [
                    'granted_at' => now(),
                    'created_by' => 1,
                ]);
            }
        }

        // Threat Hunters - advanced threat detection
        $threatHunters = $users->whereIn('username', ['threat_hunter', 'dark_web_analyst']);
        foreach ($threatHunters as $hunter) {
            $huntingSubmodules = $submodules->whereIn('code', [
                'MANAGE_FEEDS', 'OSINT_COLLECT', 'DARK_WEB', 'IOC_DB', 
                'IOC_ANALYSIS', 'THREAT_ATTR', 'HUNT_CAMPAIGNS', 
                'BEHAVIOR_ANAL', 'ADV_QUERIES'
            ]);
            
            foreach ($huntingSubmodules as $submodule) {
                $hunter->submodules()->attach($submodule->id, [
                    'granted_at' => now(),
                    'created_by' => 1,
                ]);
            }
        }

        // Incident Response Leaders
        $incidentLeads = $users->whereIn('username', ['incident_lead']);
        foreach ($incidentLeads as $lead) {
            $irSubmodules = $submodules->whereIn('code', [
                'INC_DASH', 'CREATE_INC', 'INC_TIMELINE', 'CONTAINMENT',
                'COMM_PLANS', 'RECOVERY_OPS', 'VIEW_ALERTS', 'ALERT_TRIAGE'
            ]);
            
            foreach ($irSubmodules as $submodule) {
                $lead->submodules()->attach($submodule->id, [
                    'granted_at' => now(),
                    'created_by' => 1,
                ]);
            }
        }

        // Penetration Testers
        $penTesters = $users->whereIn('username', ['pentest_lead']);
        foreach ($penTesters as $tester) {
            $penTestSubmodules = $submodules->whereIn('code', [
                'NET_SCAN', 'WEB_SCAN', 'DB_SCAN', 'TEST_PLAN', 
                'EXPLOIT_FW', 'SOCIAL_ENG', 'RISK_MATRIX', 'REMEDIATION'
            ]);
            
            foreach ($penTestSubmodules as $submodule) {
                $tester->submodules()->attach($submodule->id, [
                    'granted_at' => now(),
                    'created_by' => 1,
                ]);
            }
        }

        // Vulnerability Analysts
        $vulnAnalysts = $users->whereIn('username', ['vuln_analyst']);
        foreach ($vulnAnalysts as $analyst) {
            $vulnSubmodules = $submodules->whereIn('code', [
                'NET_SCAN', 'WEB_SCAN', 'DB_SCAN', 'RISK_MATRIX', 
                'BIZ_IMPACT', 'REMEDIATION', 'VIEW_ASSETS'
            ]);
            
            foreach ($vulnSubmodules as $submodule) {
                $analyst->submodules()->attach($submodule->id, [
                    'granted_at' => now(),
                    'created_by' => 1,
                ]);
            }
        }

        // Forensics Experts
        $forensicsExperts = $users->whereIn('username', ['forensics_expert']);
        foreach ($forensicsExperts as $expert) {
            $forensicsSubmodules = $submodules->whereIn('code', [
                'DIGITAL_EVID', 'MEM_ANALYSIS', 'MALWARE_ANAL', 
                'INC_TIMELINE', 'IOC_ANALYSIS'
            ]);
            
            foreach ($forensicsSubmodules as $submodule) {
                $expert->submodules()->attach($submodule->id, [
                    'granted_at' => now(),
                    'created_by' => 1,
                ]);
            }
        }

        // Compliance Officers
        $complianceOfficers = $users->whereIn('username', ['compliance_officer']);
        foreach ($complianceOfficers as $officer) {
            $complianceSubmodules = $submodules->whereIn('code', [
                'SEC_POLICIES', 'PROCEDURES', 'TRAINING', 'GDPR_COMP',
                'SOX_COMP', 'ISO_COMP', 'RISK_MATRIX', 'BIZ_IMPACT'
            ]);
            
            foreach ($complianceSubmodules as $submodule) {
                $officer->submodules()->attach($submodule->id, [
                    'granted_at' => now(),
                    'created_by' => 1,
                ]);
            }
        }

        // Crypto Specialists
        $cryptoSpecialists = $users->whereIn('username', ['crypto_specialist']);
        foreach ($cryptoSpecialists as $specialist) {
            $cryptoSubmodules = $submodules->whereIn('code', [
                'MALWARE_ANAL', 'IOC_ANALYSIS', 'THREAT_ATTR', 
                'ADV_QUERIES', 'DIGITAL_EVID'
            ]);
            
            foreach ($cryptoSubmodules as $submodule) {
                $specialist->submodules()->attach($submodule->id, [
                    'granted_at' => now(),
                    'created_by' => 1,
                ]);
            }
        }
    }
}