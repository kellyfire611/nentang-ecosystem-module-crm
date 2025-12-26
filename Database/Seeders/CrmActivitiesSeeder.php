<?php

namespace Modules\Crm\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CrmActivitiesSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $faker = \Faker\Factory::create('vi_VN');
    $list = [];
    
    $activityTypes = ['CALL', 'EMAIL', 'MEETING', 'TASK', 'NOTE', 'SMS', 'SOCIAL', 'VISIT', 'DEMO', 'OTHER'];
    $activityStatuses = ['PLANNED', 'IN_PROGRESS', 'COMPLETED', 'CANCELLED', 'DEFERRED'];
    $activityPriorities = ['HIGH', 'MEDIUM', 'LOW'];
    $activityResults = ['SUCCESSFUL', 'UNSUCCESSFUL', 'FOLLOW_UP_REQUIRED', 'NO_ANSWER', 'LEFT_MESSAGE'];

    // Get sample customer, contact, and opportunity IDs
    $customerIds = DB::table('crm_customers')->pluck('id')->toArray();
    $contactIds = DB::table('crm_contacts')->pluck('id')->toArray();
    $opportunityIds = DB::table('crm_opportunities')->pluck('id')->toArray();

    for ($i = 1; $i <= 50; $i++) {
      $type = $faker->randomElement($activityTypes);
      $status = $faker->randomElement($activityStatuses);
      $scheduledStart = now()->addDays($faker->numberBetween(-30, 30));
      
      $row = [
        'activity_type' => $type,
        'activity_subject' => 'Hoạt động - ' . $faker->text(50),
        'activity_content' => $faker->text(),
        'activity_status' => $status,
        'activity_priority' => $faker->randomElement($activityPriorities),
        'activity_result' => $status === 'COMPLETED' ? $faker->randomElement($activityResults) : NULL,
        'activity_direction' => in_array($type, ['CALL', 'EMAIL']) ? $faker->randomElement(['INBOUND', 'OUTBOUND']) : NULL,
        'scheduled_start' => $scheduledStart,
        'scheduled_end' => $scheduledStart->addHours($faker->numberBetween(1, 4)),
        'actual_start' => $status === 'COMPLETED' ? $scheduledStart : NULL,
        'actual_end' => $status === 'COMPLETED' ? $scheduledStart->addHours($faker->numberBetween(1, 4)) : NULL,
        'duration_minutes' => $status === 'COMPLETED' ? $faker->numberBetween(30, 240) : NULL,
        'reminder_datetime' => $scheduledStart->subHours(1),
        'reminder_sent' => $faker->boolean(70),
        'location' => $type === 'MEETING' ? $faker->address() : NULL,
        'phone_number' => $type === 'CALL' ? $faker->phoneNumber() : NULL,
        'email_to' => $type === 'EMAIL' ? $faker->email() : NULL,
        'email_subject' => $type === 'EMAIL' ? $faker->text(50) : NULL,
        'email_opened' => $type === 'EMAIL' ? $faker->boolean(60) : NULL,
        'email_clicked' => $type === 'EMAIL' ? $faker->boolean(40) : NULL,
        'tags' => json_encode([$faker->word(), $faker->word()]),
        'is_private' => $faker->boolean(20),
        'is_pinned' => $faker->boolean(10),
        'next_action' => $faker->text(100),
        'customer_id' => $faker->randomElement($customerIds),
        'contact_id' => $faker->boolean(70) ? $faker->randomElement($contactIds) : NULL,
        'opportunity_id' => $faker->boolean(50) ? $faker->randomElement($opportunityIds) : NULL,
        'assigned_to_id' => 1,
        'created_at' => now()->subDays($faker->numberBetween(1, 60)),
        'updated_at' => now(),
        'created_by_id' => 1,
      ];
      array_push($list, $row);
    }

    DB::table('crm_activities')->insert($list);
  }
}
