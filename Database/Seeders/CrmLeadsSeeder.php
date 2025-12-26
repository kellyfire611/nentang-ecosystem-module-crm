<?php

namespace Modules\Crm\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CrmLeadsSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $faker = \Faker\Factory::create('vi_VN');
    $list = [];
    
    $salutations = ['Mr', 'Mrs', 'Ms', 'Dr'];
    $leadSources = ['WEBSITE', 'FACEBOOK', 'GOOGLE_ADS', 'REFERRAL', 'COLD_CALL', 'EVENT', 'OTHER'];
    $leadStatuses = ['NEW', 'CONTACTED', 'QUALIFIED', 'UNQUALIFIED', 'CONVERTED', 'LOST'];
    $leadRatings = ['HOT', 'WARM', 'COLD'];
    $interestLevels = ['HIGH', 'MEDIUM', 'LOW'];
    $companySizes = ['SMALL', 'MEDIUM', 'LARGE', 'ENTERPRISE'];

    for ($i = 1; $i <= 30; $i++) {
      $firstName = $faker->firstName();
      $lastName = $faker->lastName();
      
      $row = [
        'lead_code' => 'LEAD-' . str_pad($i, 4, '0', STR_PAD_LEFT),
        'salutation' => $faker->randomElement($salutations),
        'first_name' => $firstName,
        'last_name' => $lastName,
        'full_name' => $firstName . ' ' . $lastName,
        'job_title' => $faker->jobTitle(),
        'company_name' => $faker->company(),
        'industry' => $faker->word(),
        'company_size' => $faker->randomElement($companySizes),
        'website' => $faker->url(),
        'email' => $faker->email(),
        'phone' => $faker->phoneNumber(),
        'mobile' => $faker->phoneNumber(),
        'address' => $faker->address(),
        'city' => $faker->city(),
        'country' => 'Vietnam',
        'lead_source' => $faker->randomElement($leadSources),
        'lead_status' => $faker->randomElement($leadStatuses),
        'lead_rating' => $faker->randomElement($leadRatings),
        'lead_score' => $faker->numberBetween(0, 100),
        'interest_level' => $faker->randomElement($interestLevels),
        'budget_range' => $faker->numberBetween(100, 1000) . ' Triệu',
        'estimated_value' => $faker->numberBetween(100, 500) * 1000000,
        'requirement' => $faker->text(),
        'product_interest' => json_encode([$faker->word(), $faker->word()]),
        'utm_source' => $faker->word(),
        'utm_medium' => 'cpc',
        'utm_campaign' => $faker->word(),
        'notes' => $faker->text(),
        'last_activity_date' => now()->subDays($faker->numberBetween(1, 30)),
        'next_follow_up_date' => now()->addDays($faker->numberBetween(1, 15)),
        'created_at' => now()->subDays($faker->numberBetween(1, 90)),
        'updated_at' => now(),
        'created_by_id' => 1,
        'assigned_to_id' => 1,
      ];
      array_push($list, $row);
    }

    DB::table('crm_leads')->insert($list);
  }
}
