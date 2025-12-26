<?php

namespace Modules\Crm\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CrmProductCategoriesSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $list = [];
    
    $categories = [
      [
        'id' => 1,
        'category_code' => 'SOFT',
        'category_name' => 'Phần mềm',
        'category_status' => 'ACTIVE',
        'parent_path' => '/1',
        'level' => 1,
        'sort_order' => 1,
        'is_featured' => true,
        'product_count' => 0,
      ],
      [
        'id' => 2,
        'category_code' => 'SERV',
        'category_name' => 'Dịch vụ',
        'category_status' => 'ACTIVE',
        'parent_path' => '/2',
        'level' => 1,
        'sort_order' => 2,
        'is_featured' => true,
        'product_count' => 0,
      ],
      [
        'id' => 3,
        'category_code' => 'CONS',
        'category_name' => 'Tư vấn',
        'category_status' => 'ACTIVE',
        'parent_path' => '/3',
        'level' => 1,
        'sort_order' => 3,
        'is_featured' => false,
        'product_count' => 0,
      ],
      [
        'id' => 4,
        'category_code' => 'SUP',
        'category_name' => 'Hỗ trợ kỹ thuật',
        'category_status' => 'ACTIVE',
        'parent_path' => '/4',
        'level' => 1,
        'sort_order' => 4,
        'is_featured' => false,
        'product_count' => 0,
      ],
      [
        'id' => 5,
        'category_code' => 'TRAIN',
        'category_name' => 'Đào tạo',
        'category_status' => 'ACTIVE',
        'parent_path' => '/5',
        'level' => 1,
        'sort_order' => 5,
        'is_featured' => false,
        'product_count' => 0,
      ],
    ];

    foreach ($categories as $category) {
      $row = array_merge($category, [
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s'),
        'created_by_id' => 1,
      ]);
      array_push($list, $row);
    }

    DB::table('crm_product_categories')->insert($list);
  }
}
