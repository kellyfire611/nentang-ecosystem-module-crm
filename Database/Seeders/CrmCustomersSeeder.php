<?php

namespace Modules\Crm\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CrmCustomersSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $faker = \Faker\Factory::create('vi_VN');
    $list = [];
    
    $customerTypes = ['INDIVIDUAL', 'COMPANY'];
    $customerStatuses = ['ACTIVE', 'INACTIVE'];
    $customerLevels = ['STANDARD', 'SILVER', 'GOLD', 'PLATINUM'];
    $customerSources = ['WEBSITE', 'REFERRAL', 'ADVERTISEMENT', 'COLD_CALL', 'EVENT'];
    $companySizes = ['SMALL', 'MEDIUM', 'LARGE', 'ENTERPRISE'];

    for ($i = 1; $i <= 20; $i++) {
      $customerType = $faker->randomElement($customerTypes);
      $isCompany = $customerType === 'COMPANY';
      
      $row = [
        'customer_code' => 'CUST-' . str_pad($i, 4, '0', STR_PAD_LEFT),
        'customer_name' => $isCompany ? $faker->company() : $faker->name(),
        'customer_type' => $customerType,
        'customer_status' => $faker->randomElement($customerStatuses),
        'customer_level' => $faker->randomElement($customerLevels),
        'customer_source' => $faker->randomElement($customerSources),
        'tax_code' => $faker->regexify('[0-9]{10}'),
        'company_name' => $isCompany ? $faker->company() : NULL,
        'industry' => $isCompany ? $faker->word() : NULL,
        'company_size' => $isCompany ? $faker->randomElement($companySizes) : NULL,
        'website' => $faker->url(),
        'email' => $faker->email(),
        'phone' => $faker->phoneNumber(),
        'address' => $faker->address(),
        'city' => $faker->city(),
        'district' => $faker->word(),
        'country' => 'Vietnam',
        'total_orders' => $faker->numberBetween(0, 50),
        'outstanding_amount' => $faker->numberBetween(0, 500000000),
        'last_contact_date' => now()->subDays($faker->numberBetween(1, 90)),
        'created_at' => now()->subDays($faker->numberBetween(1, 180)),
        'updated_at' => now(),
        'created_by_id' => 1,
        'assigned_to_id' => 1,
      ];
      array_push($list, $row);
    }

    DB::table('crm_customers')->insert($list);
  }
}
