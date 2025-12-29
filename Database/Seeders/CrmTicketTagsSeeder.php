<?php

namespace Modules\Crm\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CrmTicketTagsSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $tags = [
      ['tag_name' => 'Khẩn cấp', 'tag_slug' => 'khan-cap', 'description' => 'Yêu cầu khẩn cấp cần xử lý ngay', 'color' => '#dc2626', 'icon' => 'fa-fire', 'tag_category' => 'Priority', 'status' => 'ACTIVE', 'display_order' => 1],
      ['tag_name' => 'VIP', 'tag_slug' => 'vip', 'description' => 'Khách hàng VIP', 'color' => '#f59e0b', 'icon' => 'fa-crown', 'tag_category' => 'Customer Type', 'status' => 'ACTIVE', 'display_order' => 2],
      ['tag_name' => 'Đã giải quyết', 'tag_slug' => 'da-giai-quyet', 'description' => 'Vấn đề đã được giải quyết', 'color' => '#10b981', 'icon' => 'fa-check-circle', 'tag_category' => 'Status', 'status' => 'ACTIVE', 'display_order' => 3],
      ['tag_name' => 'Cần hỗ trợ cao cấp', 'tag_slug' => 'can-ho-tro-cao-cap', 'description' => 'Cần chuyên gia cao cấp', 'color' => '#8b5cf6', 'icon' => 'fa-user-tie', 'tag_category' => 'Escalation', 'status' => 'ACTIVE', 'display_order' => 4],
      ['tag_name' => 'Lỗi nghiêm trọng', 'tag_slug' => 'loi-nghiem-trong', 'description' => 'Lỗi nghiêm trọng ảnh hưởng nhiều người', 'color' => '#ef4444', 'icon' => 'fa-exclamation-triangle', 'tag_category' => 'Severity', 'status' => 'ACTIVE', 'display_order' => 5],
      ['tag_name' => 'Cải tiến', 'tag_slug' => 'cai-tien', 'description' => 'Đề xuất cải tiến', 'color' => '#3b82f6', 'icon' => 'fa-chart-line', 'tag_category' => 'Type', 'status' => 'ACTIVE', 'display_order' => 6],
      ['tag_name' => 'Tài liệu', 'tag_slug' => 'tai-lieu', 'description' => 'Cần tài liệu hướng dẫn', 'color' => '#06b6d4', 'icon' => 'fa-book', 'tag_category' => 'Type', 'status' => 'ACTIVE', 'display_order' => 7],
      ['tag_name' => 'Đào tạo', 'tag_slug' => 'dao-tao', 'description' => 'Cần đào tạo sử dụng', 'color' => '#14b8a6', 'icon' => 'fa-graduation-cap', 'tag_category' => 'Type', 'status' => 'ACTIVE', 'display_order' => 8],
      ['tag_name' => 'Lỗi thanh toán', 'tag_slug' => 'loi-thanh-toan', 'description' => 'Lỗi liên quan đến thanh toán', 'color' => '#f97316', 'icon' => 'fa-credit-card', 'tag_category' => 'Category', 'status' => 'ACTIVE', 'display_order' => 9],
      ['tag_name' => 'Lỗi đăng nhập', 'tag_slug' => 'loi-dang-nhap', 'description' => 'Không thể đăng nhập', 'color' => '#eab308', 'icon' => 'fa-sign-in-alt', 'tag_category' => 'Category', 'status' => 'ACTIVE', 'display_order' => 10],
      ['tag_name' => 'Chậm', 'tag_slug' => 'cham', 'description' => 'Hệ thống chạy chậm', 'color' => '#84cc16', 'icon' => 'fa-hourglass-half', 'tag_category' => 'Performance', 'status' => 'ACTIVE', 'display_order' => 11],
      ['tag_name' => 'Tính năng mới', 'tag_slug' => 'tinh-nang-moi', 'description' => 'Yêu cầu tính năng mới', 'color' => '#a855f7', 'icon' => 'fa-plus-circle', 'tag_category' => 'Type', 'status' => 'ACTIVE', 'display_order' => 12],
      ['tag_name' => 'Đã từ chối', 'tag_slug' => 'da-tu-choi', 'description' => 'Yêu cầu bị từ chối', 'color' => '#64748b', 'icon' => 'fa-times-circle', 'tag_category' => 'Status', 'status' => 'ACTIVE', 'display_order' => 13],
      ['tag_name' => 'Đang nghiên cứu', 'tag_slug' => 'dang-nghien-cuu', 'description' => 'Đang nghiên cứu giải pháp', 'color' => '#6366f1', 'icon' => 'fa-search', 'tag_category' => 'Status', 'status' => 'ACTIVE', 'display_order' => 14],
      ['tag_name' => 'Không thể tái tạo', 'tag_slug' => 'khong-the-tai-tao', 'description' => 'Không thể tái tạo lỗi', 'color' => '#71717a', 'icon' => 'fa-question', 'tag_category' => 'Status', 'status' => 'ACTIVE', 'display_order' => 15],
    ];

    $list = [];
    foreach ($tags as $tag) {
      $list[] = array_merge($tag, [
        'usage_count' => 0,
        'auto_apply' => false,
        'created_at' => now(),
        'updated_at' => now(),
        'created_by_id' => 1,
      ]);
    }

    DB::table('crm_ticket_tags')->insert($list);
  }
}
