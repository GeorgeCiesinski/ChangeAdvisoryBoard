<?php

/**
 * @file
 * Realistic short CAB change-request titles and free-text templates.
 */

/**
 * @return string[]
 */
function cab_change_request_titles(): array {
  return [
    'Upgrade Identity Gateway to 4.2.1',
    'Apply Critical Patch to Student Portal',
    'Migrate File Share to New Storage Array',
    'Renew TLS Certificates for Public Sites',
    'Deploy Wi-Fi Controller Firmware Update',
    'Expand VPN Capacity for Remote Staff',
    'Cut Over DNS for Alumni Portal',
    'Patch Database Cluster Minor Release',
    'Replace Edge Firewall Pair',
    'Enable MFA for Admin Accounts',
    'Upgrade Load Balancers to Supported Build',
    'Deploy Endpoint Protection Agent Update',
    'Migrate Print Queues to New Print Server',
    'Refresh Backup Appliance Firmware',
    'Cut Over Staff Portal to New CDN',
    'Apply Kernel Security Patches to Linux Fleet',
    'Upgrade Classroom AV Control Software',
    'Replace Core Switch Stack in Building B',
    'Deploy Password Vault Agent Update',
    'Migrate Helpdesk Ticketing to New Tenant',
    'Upgrade Library Discovery Layer',
    'Patch Virtualization Host Cluster',
    'Renew Wildcard Certificate for Intranet',
    'Deploy Secure Email Gateway Update',
    'Expand Wireless Coverage in Residence Hall',
    'Cut Over SFTP Landing Zone',
    'Upgrade Monitoring Agents Campus-Wide',
    'Apply Database Security Hotfix',
    'Replace Aging SAN Controllers',
    'Enable Conditional Access for Remote Admins',
    'Upgrade Video Conferencing Room Systems',
    'Migrate Department Shares Off Legacy NAS',
    'Deploy OS Image Refresh for Labs',
    'Patch Web Application Firewall Ruleset',
    'Upgrade DHCP Failover Pair',
    'Cut Over Payment Gateway Endpoint',
    'Refresh Firewall Rulebase for DMZ',
    'Deploy MFA Prompt Hardening',
    'Upgrade Campus Card Reader Firmware',
    'Migrate LDAP Bind to New Directory Nodes',
  ];
}

/**
 * Decision-maker names used in backout triggers (Fighting Baseball style).
 *
 * @return string[]
 */
function cab_change_request_decision_makers(): array {
  return [
    'Todd Bonzalez',
    'Bobson Dugnutt',
    'Sleve McDichael',
    'Karl Dandleton',
    'Willie Dustice',
    'Mike Truk',
    'Dwigt Rortugal',
    'Glenallen Mixon',
    'Rey McSriff',
    'Shown Furcotte',
  ];
}

/**
 * Build short free-text values for a change request.
 *
 * @return array<string, string>
 *   Field machine name => text value.
 */
function cab_change_request_field_values(int $nid, string $title, string $decision_maker): array {
  $variant = $nid % 3;
  $system = preg_replace('/^(Upgrade|Apply|Migrate|Renew|Deploy|Expand|Cut Over|Patch|Replace|Enable|Refresh)\s+/i', '', $title) ?: 'target system';

  $proposed = [
    "Upgrade and validate {$system} during the approved maintenance window, then smoke-test priority services.",
    "Implement {$title} with a staged rollout, starting on standby components before failing over production.",
    "Complete {$title} following the documented runbook and confirm health checks before closing the window.",
  ][$variant];

  $rationale = [
    'Current release is approaching vendor end-of-support and includes required security fixes.',
    'Capacity and reliability risks on the current platform; this change restores a supported baseline.',
    'Compliance and operational requirements call for this update before the next audit cycle.',
  ][$variant];

  $release = [
    '1) Snapshot configs. 2) Upgrade standby. 3) Fail over and upgrade primary. 4) Smoke-test. 5) Monitor 30 minutes.',
    '1) Notify stakeholders. 2) Drain traffic. 3) Apply update. 4) Validate critical paths. 5) Restore traffic and watch alerts.',
    '1) Backup current state. 2) Apply change in maintenance mode. 3) Run checklist. 4) Exit maintenance. 5) Hand off to on-call.',
  ][$variant];

  $backout = [
    'Revert to the pre-change snapshot, fail back to the previous active node, and re-check login and core apps.',
    'Roll back the package or firmware, restore prior configs from backup, and confirm monitoring is clean.',
    'Undo the cutover, point traffic at the previous endpoint, and verify services return to baseline.',
  ][$variant];

  return [
    'field_proposed_change' => $proposed,
    'field_rationale' => $rationale,
    'field_affected_services' => 'Priority apps and related auth, portal, and network paths may see brief interruption during the window.',
    'field_impacted_services' => 'Student and staff facing services tied to this stack; expect short reconnects if sessions drop.',
    'field_impacted_areas' => 'Campus network edge, identity services, and dependent departmental applications.',
    'field_communication_recipients' => 'IT on-call, service owners, and the support centre distribution list.',
    'field_community_message' => 'Scheduled maintenance may briefly interrupt related services; check the status page for updates.',
    'field_support_centre_instruction' => 'If users report failures, confirm the maintenance window, check the status page, and escalate to on-call.',
    'field_required_resources' => 'Two engineers on-call, change owner available by phone, and access to backup/restore tooling.',
    'field_backout_trigger' => "Abort if critical services fail validation for more than 15 minutes; decision by {$decision_maker}.",
    'field_backout_plan' => $backout,
    'field_design_steps' => 'Review vendor notes, stage in lower environment, document cutover and validation steps, then CAB review.',
    'field_design_testing' => 'Validated in staging with login, core workflows, and rollback rehearsal completed successfully.',
    'field_release_steps' => $release,
    'field_production_testing' => 'Post-change: verify auth, key URLs, monitoring green, and sample user journeys.',
    'field_chair_notes' => 'Board reviewed risk and scheduling; proceed in the published window with standard monitoring.',
    'field_complexity_explanation' => 'Moderate complexity due to failover steps and dependency on identity and network services.',
    'field_familiarity_explanation' => 'Team has completed similar upgrades; runbook and rollback were rehearsed in staging.',
    'field_impact_explanation' => 'Failure could interrupt login or dependent apps until rollback; blast radius is limited to this stack.',
    'field_outage_window' => 'Up to 30 minutes within the approved maintenance window if failover is required.',
    'field_outage_gap' => 'Users may need to re-authenticate; batch jobs should be paused until validation completes.',
    'field_change_executed' => 'Change completed per runbook; validation checks passed and monitoring remained stable.',
    'field_desired_result' => 'System on the target release with successful smoke tests and no open Sev-1/2 incidents.',
    'field_issues_experienced' => 'No material issues during execution; one transient alert cleared after failover settled.',
    'field_post_release_issues' => 'No client-facing post-release issues reported in the follow-up window.',
  ];
}
