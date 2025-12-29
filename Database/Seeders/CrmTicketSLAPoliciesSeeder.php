<?php

namespace Modules\Crm\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CrmTicketSLAPoliciesSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $policies = [
      [
        'policy_name' => 'SLA Khẩn cấp',
        'policy_code' => 'SLA-URGENT',
        'description' => 'Chính sách SLA cho các ticket khẩn cấp',
        'status' => 'ACTIVE',
        'is_default' => false,
        'priority_order' => 1,
        'conditions' => json_encode(['priority' => ['URGENT']]),
        'apply_to_priority' => 'URGENT',
        'apply_to_categories' => null,
        'apply_to_channels' => null,
        'first_response_time' => 15, // 15 minutes
        'next_response_time' => 30,
        'resolution_time' => 120, // 2 hours
        'use_business_hours' => false,
        'business_hours_id' => 2, // 24/7
        'enable_escalation' => true,
        'escalation_level_1_time' => 10,
        'escalation_level_1_user_id' => 1,
        'escalation_level_2_time' => 30,
        'escalation_level_2_user_id' => 1,
        'escalation_level_3_time' => 60,
        'escalation_level_3_user_id' => 1,
        'send_warning_notifications' => true,
        'warning_before_breach' => 5,
        'auto_close_resolved_tickets' => false,
        'track_violations' => true,
        'include_in_reports' => true,
        'effective_from' => now()->subDays(30),
        'effective_to' => null,
        'created_at' => now(),
        'updated_at' => now(),
        'created_by_id' => 1,
      ],
      [
        'policy_name' => 'SLA Cao',
        'policy_code' => 'SLA-HIGH',
        'description' => 'Chính sách SLA cho các ticket mức ưu tiên cao',
        'status' => 'ACTIVE',
        'is_default' => false,
        'priority_order' => 2,
        'conditions' => json_encode(['priority' => ['HIGH']]),
        'apply_to_priority' => 'HIGH',
        'apply_to_categories' => null,
        'apply_to_channels' => null,
        'first_response_time' => 60, // 1 hour
        'next_response_time' => 120,
        'resolution_time' => 480, // 8 hours
        'use_business_hours' => true,
        'business_hours_id' => 1,
        'enable_escalation' => true,
        'escalation_level_1_time' => 45,
        'escalation_level_1_user_id' => 1,
        'escalation_level_2_time' => 240,
        'escalation_level_2_user_id' => 1,
        'escalation_level_3_time' => null,
        'escalation_level_3_user_id' => null,
        'send_warning_notifications' => true,
        'warning_before_breach' => 30,
        'auto_close_resolved_tickets' => false,
        'track_violations' => true,
        'include_in_reports' => true,
        'effective_from' => now()->subDays(30),
        'effective_to' => null,
        'created_at' => now(),
        'updated_at' => now(),
        'created_by_id' => 1,
      ],
      [
        'policy_name' => 'SLA Tiêu chuẩn',
        'policy_code' => 'SLA-STANDARD',
        'description' => 'Chính sách SLA tiêu chuẩn',
        'status' => 'ACTIVE',
        'is_default' => true,
        'priority_order' => 3,
        'conditions' => json_encode(['priority' => ['MEDIUM', 'LOW']]),
        'apply_to_priority' => 'MEDIUM,LOW',
        'apply_to_categories' => null,
        'apply_to_channels' => null,
        'first_response_time' => 240, // 4 hours
        'next_response_time' => 480,
        'resolution_time' => 1440, // 24 hours
        'use_business_hours' => true,
        'business_hours_id' => 1,
        'enable_escalation' => false,
        'escalation_level_1_time' => null,
        'escalation_level_1_user_id' => null,
        'escalation_level_2_time' => null,
        'escalation_level_2_user_id' => null,
        'escalation_level_3_time' => null,
        'escalation_level_3_user_id' => null,
        'send_warning_notifications' => true,
        'warning_before_breach' => 60,
        'auto_close_resolved_tickets' => true,
        
        'track_violations' => true,
        'include_in_reports' => true,
        'effective_from' => now()->subDays(30),
        'effective_to' => null,
        'created_at' => now(),
        'updated_at' => now(),
        'created_by_id' => 1,
      ],
      [
        'policy_name' => 'SLA Khiếu nại',
        'policy_code' => 'SLA-COMPLAINT',
        'description' => 'Chính sách SLA cho khiếu nại khách hàng',
        'status' => 'ACTIVE',
        'is_default' => false,
        'priority_order' => 1,
        'conditions' => json_encode(['category_id' => [6]]),
        'apply_to_priority' => null,
        'apply_to_categories' => '6',
        'apply_to_channels' => null,
        'first_response_time' => 30, // 30 minutes
        'next_response_time' => 60,
        'resolution_time' => 240, // 4 hours
        'use_business_hours' => true,
        'business_hours_id' => 1,
        'enable_escalation' => true,
        'escalation_level_1_time' => 20,
        'escalation_level_1_user_id' => 1,
        'escalation_level_2_time' => 120,
        'escalation_level_2_user_id' => 1,
        'escalation_level_3_time' => null,
        'escalation_level_3_user_id' => null,
        'send_warning_notifications' => true,
        'warning_before_breach' => 15,
        'auto_close_resolved_tickets' => false,
        'track_violations' => true,
        'include_in_reports' => true,
        'effective_from' => now()->subDays(30),
        'effective_to' => null,
        'created_at' => now(),
        'updated_at' => now(),
        'created_by_id' => 1,
      ],
    ];

    DB::table('crm_ticket_sla_policies')->insert($policies);
  }
}
