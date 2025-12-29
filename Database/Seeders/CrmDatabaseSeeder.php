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
use Modules\Crm\Database\Seeders\CrmTicketCategoriesSeeder;
use Modules\Crm\Database\Seeders\CrmBusinessHoursSeeder;
use Modules\Crm\Database\Seeders\CrmTicketTagsSeeder;
use Modules\Crm\Database\Seeders\CrmTicketCannedResponsesSeeder;
use Modules\Crm\Database\Seeders\CrmTicketSLAPoliciesSeeder;
use Modules\Crm\Database\Seeders\CrmTicketsSeeder;
use Modules\Crm\Database\Seeders\CrmTicketConversationsSeeder;
use Modules\Crm\Database\Seeders\CrmTicketAttachmentsSeeder;
use Modules\Crm\Database\Seeders\CrmTicketReviewsSeeder;
use Modules\Crm\Database\Seeders\CrmTicketHistorySeeder;
use Modules\Crm\Database\Seeders\CrmTicketTagPivotSeeder;

class CrmDatabaseSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $this->call([
      // Products & Customers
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
      
      // Ticketing System
      CrmTicketCategoriesSeeder::class,
      CrmBusinessHoursSeeder::class,
      CrmTicketTagsSeeder::class,
      CrmTicketCannedResponsesSeeder::class,
      CrmTicketSLAPoliciesSeeder::class,
      CrmTicketsSeeder::class,
      CrmTicketConversationsSeeder::class,
      CrmTicketAttachmentsSeeder::class,
      CrmTicketReviewsSeeder::class,
      CrmTicketHistorySeeder::class,
      CrmTicketTagPivotSeeder::class,
    ]);
  }
}
