<?php

namespace Modules\Crm\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CrmTasksSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $faker = \Faker\Factory::create('vi_VN');
    $list = [];
    
    $taskTypes = ['CALL', 'EMAIL', 'MEETING', 'TODO', 'FOLLOW_UP', 'REMINDER', 'DEADLINE', 'OTHER'];
    $taskStatuses = ['NOT_STARTED', 'IN_PROGRESS', 'COMPLETED', 'WAITING', 'DEFERRED', 'CANCELLED'];
    $taskPriorities = ['URGENT', 'HIGH', 'MEDIUM', 'LOW'];
    $recurrencePatterns = ['DAILY', 'WEEKLY', 'MONTHLY', 'YEARLY'];

    // Get sample customer, contact, and opportunity IDs
    $customerIds = DB::table('crm_customers')->pluck('id')->toArray();
    $contactIds = DB::table('crm_contacts')->pluck('id')->toArray();
    $opportunityIds = DB::table('crm_opportunities')->pluck('id')->toArray();

    for ($i = 1; $i <= 40; $i++) {
      $dueDate = now()->addDays($faker->numberBetween(1, 90));
      $startDate = $dueDate->subDays($faker->numberBetween(5, 30));
      $isCompleted = $faker->boolean(40);
      
      $row = [
        'task_code' => 'TASK-' . str_pad($i, 4, '0', STR_PAD_LEFT),
        'task_subject' => 'Công việc - ' . $faker->text(50),
        'task_description' => $faker->text(),
        'task_type' => $faker->randomElement($taskTypes),
        'task_status' => $faker->randomElement($taskStatuses),
        'task_priority' => $faker->randomElement($taskPriorities),
        'due_date' => $dueDate,
        'start_date' => $startDate,
        'completed_date' => $isCompleted ? $dueDate->subDays($faker->numberBetween(1, 10)) : NULL,
        'reminder_date' => $dueDate->subDays(1),
        'reminder_sent' => $faker->boolean(80),
        'is_recurring' => $faker->boolean(20),
        'recurrence_pattern' => $faker->boolean(20) ? $faker->randomElement($recurrencePatterns) : NULL,
        'recurrence_interval' => $faker->boolean(20) ? $faker->numberBetween(1, 4) : NULL,
        'progress_percent' => $isCompleted ? 100 : $faker->numberBetween(0, 90),
        'estimated_hours' => $faker->numberBetween(1, 40),
        'actual_hours' => $isCompleted ? $faker->numberBetween(1, 40) : NULL,
        'notes' => $faker->text(),
        'tags' => json_encode([$faker->word()]),
        'customer_id' => $faker->boolean(70) ? $faker->randomElement($customerIds) : NULL,
        'contact_id' => $faker->boolean(50) ? $faker->randomElement($contactIds) : NULL,
        'opportunity_id' => $faker->boolean(60) ? $faker->randomElement($opportunityIds) : NULL,
        'assigned_to_id' => 1,
        'created_at' => now()->subDays($faker->numberBetween(1, 30)),
        'updated_at' => now(),
        'created_by_id' => 1,
      ];
      array_push($list, $row);
    }

    DB::table('crm_tasks')->insert($list);
  }
}
