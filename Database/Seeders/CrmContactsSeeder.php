<?php

namespace Modules\Crm\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CrmContactsSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $faker = \Faker\Factory::create('vi_VN');
    $list = [];
    
    $salutations = ['Mr', 'Mrs', 'Ms', 'Dr'];
    $genders = ['MALE', 'FEMALE', 'OTHER'];
    $contactStatuses = ['ACTIVE', 'INACTIVE', 'UNSUBSCRIBED'];
    $preferredMethods = ['EMAIL', 'PHONE', 'SMS', 'MEETING'];

    // Get all customer IDs
    $customerIds = DB::table('crm_customers')->pluck('id')->toArray();

    foreach ($customerIds as $customerId) {
      // 2-3 contacts per customer
      $contactCount = $faker->numberBetween(2, 3);
      
      for ($j = 0; $j < $contactCount; $j++) {
        $firstName = $faker->firstName();
        $lastName = $faker->lastName();
        
        $row = [
          'contact_code' => 'CONT-' . str_pad(DB::table('crm_contacts')->max('id') + 1, 4, '0', STR_PAD_LEFT),
          'salutation' => $faker->randomElement($salutations),
          'first_name' => $firstName,
          'last_name' => $lastName,
          'full_name' => $firstName . ' ' . $lastName,
          'job_title' => $faker->jobTitle(),
          'department' => $faker->word(),
          'email' => $faker->email(),
          'phone' => $faker->phoneNumber(),
          'mobile' => $faker->phoneNumber(),
          'gender' => $faker->randomElement($genders),
          'date_of_birth' => $faker->dateTimeBetween('-60 years', '-20 years'),
          'is_primary' => $j === 0,
          'is_decision_maker' => $faker->boolean(30),
          'contact_status' => $faker->randomElement($contactStatuses),
          'preferred_contact_method' => $faker->randomElement($preferredMethods),
          'customer_id' => $customerId,
          'last_contact_date' => now()->subDays($faker->numberBetween(1, 60)),
          'created_at' => now()->subDays($faker->numberBetween(1, 180)),
          'updated_at' => now(),
          'created_by_id' => 1,
        ];
        array_push($list, $row);
      }
    }

    DB::table('crm_contacts')->insert($list);
  }
}
