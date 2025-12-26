<?php

namespace Modules\Crm\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CrmQuoteItemsSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $faker = \Faker\Factory::create('vi_VN');
    $list = [];
    
    $itemTypes = ['PRODUCT', 'SERVICE', 'CUSTOM'];
    $discountTypes = ['PERCENTAGE', 'FIXED_AMOUNT'];

    // Get sample quote and product IDs
    $quoteIds = DB::table('crm_quotes')->pluck('id')->toArray();
    $productIds = DB::table('crm_products')->pluck('id')->toArray();

    $lineNumber = 1;
    foreach ($quoteIds as $quoteId) {
      // 2-5 items per quote
      $itemCount = $faker->numberBetween(2, 5);
      $lineNumber = 1;
      
      for ($j = 0; $j < $itemCount; $j++) {
        $quantity = $faker->numberBetween(1, 100);
        $unitPrice = $faker->numberBetween(1, 50) * 1000000;
        $discountPercent = $faker->boolean(50) ? $faker->numberBetween(5, 20) : 0;
        $discountAmount = $unitPrice * $quantity * $discountPercent / 100;
        $taxRate = 10;
        $subtotal = $unitPrice * $quantity - $discountAmount;
        $taxAmount = $subtotal * $taxRate / 100;
        $lineTotal = $subtotal + $taxAmount;
        
        $row = [
          'item_type' => $faker->randomElement($itemTypes),
          'item_code' => 'ITEM-' . str_pad($j + 1, 2, '0', STR_PAD_LEFT),
          'item_name' => $faker->word() . ' ' . $faker->word(),
          'item_description' => $faker->text(),
          'quantity' => $quantity,
          'unit' => 'Cái',
          'unit_price' => $unitPrice,
          'cost_price' => $unitPrice * 0.6,
          'original_price' => $unitPrice,
          'discount_type' => $discountPercent > 0 ? $faker->randomElement($discountTypes) : NULL,
          'discount_percent' => $discountPercent,
          'discount_amount' => $discountAmount,
          'is_taxable' => true,
          'tax_rate' => $taxRate,
          'tax_amount' => $taxAmount,
          'line_total' => $lineTotal,
          'line_number' => $lineNumber,
          'sort_order' => $j,
          'quote_id' => $quoteId,
          'product_id' => $faker->boolean(70) ? $faker->randomElement($productIds) : NULL,
          'created_at' => now(),
          'updated_at' => now(),
          'created_by_id' => 1,
        ];
        array_push($list, $row);
        $lineNumber++;
      }
    }

    DB::table('crm_quote_items')->insert($list);
  }
}
