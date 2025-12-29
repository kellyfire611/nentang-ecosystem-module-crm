<?php

namespace Modules\Crm\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CrmTicketCategoriesSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $categories = [
      [
        'category_code' => 'TECH-SUPPORT',
        'category_name' => 'Hỗ trợ kỹ thuật',
        'category_slug' => 'ho-tro-ky-thuat',
        'description' => 'Các vấn đề liên quan đến kỹ thuật, lỗi hệ thống, bug',
        'icon' => 'fa-wrench',
        'color' => '#3b82f6',
        'parent_id' => null,
        'default_response_time' => 60, // 1 hour
        'default_resolution_time' => 480, // 8 hours
        'status' => 'ACTIVE',
        'display_order' => 1,
        'enable_kb_suggestion' => true,
        'created_at' => now(),
        'updated_at' => now(),
        'created_by_id' => 1,
      ],
      [
        'category_code' => 'TECH-BUG',
        'category_name' => 'Báo lỗi',
        'category_slug' => 'bao-loi',
        'description' => 'Báo cáo lỗi phần mềm',
        'icon' => 'fa-bug',
        'color' => '#ef4444',
        'parent_id' => 1, // Child of Tech Support
        'default_response_time' => 30,
        'default_resolution_time' => 240,
        'status' => 'ACTIVE',
        'display_order' => 1,
        'enable_kb_suggestion' => true,
        'created_at' => now(),
        'updated_at' => now(),
        'created_by_id' => 1,
      ],
      [
        'category_code' => 'BILLING',
        'category_name' => 'Thanh toán & Hóa đơn',
        'category_slug' => 'thanh-toan-hoa-don',
        'description' => 'Vấn đề về thanh toán, hóa đơn, phí',
        'icon' => 'fa-money-bill',
        'color' => '#10b981',
        'parent_id' => null,
        'default_response_time' => 120,
        'default_resolution_time' => 1440, // 24 hours
        'status' => 'ACTIVE',
        'display_order' => 2,
        'enable_kb_suggestion' => true,
        'created_at' => now(),
        'updated_at' => now(),
        'created_by_id' => 1,
      ],
      [
        'category_code' => 'ACCOUNT',
        'category_name' => 'Tài khoản',
        'category_slug' => 'tai-khoan',
        'description' => 'Vấn đề về tài khoản, đăng nhập, mật khẩu',
        'icon' => 'fa-user',
        'color' => '#8b5cf6',
        'parent_id' => null,
        'default_response_time' => 30,
        'default_resolution_time' => 120,
        'status' => 'ACTIVE',
        'display_order' => 3,
        'enable_kb_suggestion' => true,
        'created_at' => now(),
        'updated_at' => now(),
        'created_by_id' => 1,
      ],
      [
        'category_code' => 'FEATURE-REQUEST',
        'category_name' => 'Yêu cầu tính năng',
        'category_slug' => 'yeu-cau-tinh-nang',
        'description' => 'Đề xuất tính năng mới',
        'icon' => 'fa-lightbulb',
        'color' => '#f59e0b',
        'parent_id' => null,
        'default_response_time' => 240,
        'default_resolution_time' => 2880, // 48 hours
        'status' => 'ACTIVE',
        'display_order' => 4,
        'enable_kb_suggestion' => false,
        'created_at' => now(),
        'updated_at' => now(),
        'created_by_id' => 1,
      ],
      [
        'category_code' => 'COMPLAINT',
        'category_name' => 'Khiếu nại',
        'category_slug' => 'khieu-nai',
        'description' => 'Khiếu nại về dịch vụ, sản phẩm',
        'icon' => 'fa-exclamation-triangle',
        'color' => '#dc2626',
        'parent_id' => null,
        'default_response_time' => 15,
        'default_resolution_time' => 240,
        'status' => 'ACTIVE',
        'display_order' => 5,
        'enable_kb_suggestion' => false,
        'created_at' => now(),
        'updated_at' => now(),
        'created_by_id' => 1,
      ],
      [
        'category_code' => 'GENERAL',
        'category_name' => 'Câu hỏi chung',
        'category_slug' => 'cau-hoi-chung',
        'description' => 'Câu hỏi chung về sản phẩm, dịch vụ',
        'icon' => 'fa-question-circle',
        'color' => '#6b7280',
        'parent_id' => null,
        'default_response_time' => 180,
        'default_resolution_time' => 720,
        'status' => 'ACTIVE',
        'display_order' => 6,
        'enable_kb_suggestion' => true,
        'created_at' => now(),
        'updated_at' => now(),
        'created_by_id' => 1,
      ],
      [
        'category_code' => 'SALES',
        'category_name' => 'Tư vấn bán hàng',
        'category_slug' => 'tu-van-ban-hang',
        'description' => 'Tư vấn sản phẩm, báo giá',
        'icon' => 'fa-shopping-cart',
        'color' => '#06b6d4',
        'parent_id' => null,
        'default_response_time' => 60,
        'default_resolution_time' => 480,
        'status' => 'ACTIVE',
        'display_order' => 7,
        'enable_kb_suggestion' => true,
        'created_at' => now(),
        'updated_at' => now(),
        'created_by_id' => 1,
      ],
    ];

    DB::table('crm_ticket_categories')->insert($categories);
  }
}
