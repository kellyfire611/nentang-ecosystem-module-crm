<?php

namespace Modules\Crm\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CrmProductsSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $faker = \Faker\Factory::create('vi_VN');
    $list = [];
    
    $products = [
      [
        'product_code' => 'PROD-001',
        'product_name' => 'Phần mềm quản lý bán hàng CRM',
        'product_description' => 'Phần mềm quản lý quan hệ khách hàng toàn diện',
        'product_type' => 'SERVICE',
        'product_status' => 'ACTIVE',
        'sku' => 'CRM-001',
        'unit' => 'Bộ',
        'base_price' => 50000000,
        'cost_price' => 20000000,
        'min_price' => 40000000,
        'tax_rate' => 10,
        'currency' => 'VND',
        'is_taxable' => true,
        'quantity_in_stock' => 100,
        'category_id' => 1,
      ],
      [
        'product_code' => 'PROD-002',
        'product_name' => 'Dịch vụ hỗ trợ kỹ thuật 24/7',
        'product_description' => 'Hỗ trợ kỹ thuật toàn thời gian',
        'product_type' => 'SERVICE',
        'product_status' => 'ACTIVE',
        'sku' => 'SUPP-001',
        'unit' => 'Năm',
        'base_price' => 10000000,
        'cost_price' => 3000000,
        'min_price' => 8000000,
        'tax_rate' => 10,
        'currency' => 'VND',
        'is_taxable' => true,
        'quantity_in_stock' => 50,
        'category_id' => 4,
      ],
      [
        'product_code' => 'PROD-003',
        'product_name' => 'Tư vấn triển khai ERP',
        'product_description' => 'Dịch vụ tư vấn và triển khai hệ thống ERP',
        'product_type' => 'SERVICE',
        'product_status' => 'ACTIVE',
        'sku' => 'CONS-001',
        'unit' => 'Dự án',
        'base_price' => 100000000,
        'cost_price' => 40000000,
        'min_price' => 80000000,
        'tax_rate' => 10,
        'currency' => 'VND',
        'is_taxable' => true,
        'quantity_in_stock' => 20,
        'category_id' => 3,
      ],
      [
        'product_code' => 'PROD-004',
        'product_name' => 'Khóa đào tạo quản trị doanh nghiệp',
        'product_description' => 'Khóa đào tạo về quản trị doanh nghiệp hiệu quả',
        'product_type' => 'SERVICE',
        'product_status' => 'ACTIVE',
        'sku' => 'TRAIN-001',
        'unit' => 'Khóa',
        'base_price' => 25000000,
        'cost_price' => 10000000,
        'min_price' => 20000000,
        'tax_rate' => 10,
        'currency' => 'VND',
        'is_taxable' => true,
        'quantity_in_stock' => 10,
        'category_id' => 5,
      ],
      [
        'product_code' => 'PROD-005',
        'product_name' => 'Giấy phép sử dụng phần mềm (1 năm)',
        'product_description' => 'Giấy phép sử dụng phần mềm CRM trong 1 năm',
        'product_type' => 'SUBSCRIPTION',
        'product_status' => 'ACTIVE',
        'sku' => 'LIC-001',
        'unit' => 'Năm',
        'base_price' => 5000000,
        'cost_price' => 1000000,
        'min_price' => 4000000,
        'tax_rate' => 10,
        'currency' => 'VND',
        'is_taxable' => true,
        'quantity_in_stock' => 1000,
        'category_id' => 1,
      ],
    ];

    foreach ($products as $product) {
      $row = array_merge($product, [
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s'),
        'created_by_id' => 1,
        'usage_count' => 0,
      ]);
      array_push($list, $row);
    }

    DB::table('crm_products')->insert($list);
  }
}
