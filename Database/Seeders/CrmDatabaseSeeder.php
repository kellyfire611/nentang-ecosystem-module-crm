<?php

namespace Modules\Crm\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\Crm\Database\Seeders\CrmProductCategoriesSeeder;
use Modules\Crm\Database\Seeders\CrmProductsSeeder;
use Modules\Crm\Database\Seeders\CrmCustomersSeeder;
use Modules\Crm\Database\Seeders\CrmContactsSeeder;
use Modules\Crm\Database\Seeders\CrmLeadsSeeder;
use Modules\Crm\Database\Seeders\CrmOpportunitiesSeeder;
use Modules\Crm\Database\Seeders\CrmActivitiesSeeder;
use Modules\Crm\Database\Seeders\CrmQuotesSeeder;
use Modules\Crm\Database\Seeders\CrmQuoteItemsSeeder;
use Modules\Crm\Database\Seeders\CrmTasksSeeder;

class CrmDatabaseSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $this->call([
      CrmProductCategoriesSeeder::class,
      CrmProductsSeeder::class,
      CrmCustomersSeeder::class,
      CrmContactsSeeder::class,
      CrmLeadsSeeder::class,
      CrmOpportunitiesSeeder::class,
      CrmActivitiesSeeder::class,
      CrmQuotesSeeder::class,
      CrmQuoteItemsSeeder::class,
      CrmTasksSeeder::class,
    ]);
  }
}
