<?php

namespace Modules\Crm\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CrmQuotesSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $faker = \Faker\Factory::create('vi_VN');
    $list = [];
    
    $quoteStatuses = ['DRAFT', 'PENDING_APPROVAL', 'APPROVED', 'SENT', 'VIEWED', 'ACCEPTED', 'REJECTED', 'EXPIRED'];
    $quoteTypes = ['STANDARD', 'RENEWAL', 'UPSELL', 'DISCOUNT', 'CUSTOM'];
    $taxTypes = ['INCLUSIVE', 'EXCLUSIVE'];
    $discountTypes = ['PERCENTAGE', 'FIXED_AMOUNT'];

    // Get sample customer, contact, and opportunity IDs
    $customerIds = DB::table('crm_customers')->pluck('id')->toArray();
    $contactIds = DB::table('crm_contacts')->pluck('id')->toArray();
    $opportunityIds = DB::table('crm_opportunities')->pluck('id')->toArray();

    for ($i = 1; $i <= 15; $i++) {
      $subtotal = $faker->numberBetween(50, 500) * 1000000;
      $discountAmount = $subtotal * 0.1;
      $taxRate = 10;
      $taxAmount = ($subtotal - $discountAmount) * $taxRate / 100;
      $totalAmount = $subtotal - $discountAmount + $taxAmount;
      
      $row = [
        'quote_number' => 'BG-' . date('Y') . '-' . str_pad($i, 4, '0', STR_PAD_LEFT),
        'quote_title' => 'Báo giá - ' . $faker->word(),
        'quote_description' => $faker->text(),
        'quote_status' => $faker->randomElement($quoteStatuses),
        'quote_type' => $faker->randomElement($quoteTypes),
        'revision' => 1,
        'is_latest_revision' => true,
        'subtotal' => $subtotal,
        'discount_type' => $faker->randomElement($discountTypes),
        'discount_percent' => 10,
        'discount_amount' => $discountAmount,
        'discount_reason' => 'Khách hàng thân thiết',
        'tax_type' => $faker->randomElement($taxTypes),
        'tax_rate' => $taxRate,
        'tax_amount' => $taxAmount,
        'total_amount' => $totalAmount,
        'currency' => 'VND',
        'quote_date' => now()->subDays($faker->numberBetween(1, 30)),
        'valid_from' => now(),
        'valid_until' => now()->addDays(30),
        'sent_at' => now()->subDays($faker->numberBetween(1, 20)),
        'viewed_at' => $faker->boolean(70) ? now()->subDays($faker->numberBetween(1, 15)) : NULL,
        'customer_name' => $faker->name(),
        'customer_email' => $faker->email(),
        'customer_phone' => $faker->phoneNumber(),
        'customer_company' => $faker->company(),
        'billing_address' => $faker->address(),
        'payment_terms' => 'Thanh toán 50% trước, 50% sau khi giao hàng',
        'delivery_terms' => 'Giao trong 30 ngày kể từ ngày ký hợp đồng',
        'warranty_terms' => 'Bảo hành 12 tháng',
        'internal_notes' => $faker->text(),
        'public_token' => bin2hex(random_bytes(16)),
        'public_token_expires_at' => now()->addDays(60),
        'view_count' => $faker->numberBetween(0, 10),
        'require_signature' => $faker->boolean(50),
        'requires_approval' => $faker->boolean(40),
        'approval_status' => $faker->randomElement(['PENDING', 'APPROVED', 'REJECTED']),
        'customer_id' => $faker->randomElement($customerIds),
        'contact_id' => $faker->boolean(70) ? $faker->randomElement($contactIds) : NULL,
        'opportunity_id' => $faker->boolean(60) ? $faker->randomElement($opportunityIds) : NULL,
        'assigned_to_id' => 1,
        'created_at' => now()->subDays($faker->numberBetween(1, 60)),
        'updated_at' => now(),
        'created_by_id' => 1,
      ];
      array_push($list, $row);
    }

    DB::table('crm_quotes')->insert($list);
  }
}
