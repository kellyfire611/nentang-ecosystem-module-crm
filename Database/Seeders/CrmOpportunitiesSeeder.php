<?php

namespace Modules\Crm\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CrmOpportunitiesSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $faker = \Faker\Factory::create('vi_VN');
    $list = [];
    
    $opportunityTypes = ['NEW_BUSINESS', 'EXISTING_BUSINESS', 'UPSELL', 'CROSS_SELL', 'RENEWAL'];
    $opportunityStages = ['PROSPECTING', 'QUALIFICATION', 'NEEDS_ANALYSIS', 'PROPOSAL', 'NEGOTIATION', 'CLOSED_WON', 'CLOSED_LOST'];
    $opportunityStatuses = ['OPEN', 'WON', 'LOST', 'SUSPENDED'];
    $leadSources = ['WEBSITE', 'FACEBOOK', 'REFERRAL', 'COLD_CALL', 'EVENT', 'OTHER'];

    // Get sample customer and contact IDs
    $customerIds = DB::table('crm_customers')->pluck('id')->toArray();
    $contactIds = DB::table('crm_contacts')->pluck('id')->toArray();

    for ($i = 1; $i <= 25; $i++) {
      $customerId = $faker->randomElement($customerIds);
      $contactId = $faker->randomElement($contactIds);
      $probability = $faker->numberBetween(10, 100);
      $amount = $faker->numberBetween(50, 500) * 1000000;
      
      $row = [
        'opportunity_code' => 'OPP-' . str_pad($i, 4, '0', STR_PAD_LEFT),
        'opportunity_name' => 'Dự án - ' . $faker->word(),
        'opportunity_description' => $faker->text(),
        'opportunity_type' => $faker->randomElement($opportunityTypes),
        'opportunity_stage' => $faker->randomElement($opportunityStages),
        'opportunity_status' => $faker->randomElement($opportunityStatuses),
        'probability' => $probability,
        'amount' => $amount,
        'currency' => 'VND',
        'expected_revenue' => $amount * $probability / 100,
        'close_date' => now()->addDays($faker->numberBetween(30, 180)),
        'lead_source' => $faker->randomElement($leadSources),
        'competitor' => $faker->company(),
        'next_step' => $faker->text(),
        'pain_points' => $faker->text(),
        'solution_proposed' => $faker->text(),
        'decision_makers' => $faker->name(),
        'budget_confirmed' => $faker->boolean(70),
        'authority_confirmed' => $faker->boolean(60),
        'need_confirmed' => $faker->boolean(80),
        'timeline_confirmed' => $faker->boolean(50),
        'notes' => $faker->text(),
        'customer_id' => $customerId,
        'contact_id' => $faker->boolean(70) ? $contactId : NULL,
        'assigned_to_id' => 1,
        'created_at' => now()->subDays($faker->numberBetween(1, 60)),
        'updated_at' => now(),
        'created_by_id' => 1,
      ];
      array_push($list, $row);
    }

    DB::table('crm_opportunities')->insert($list);
  }
}
