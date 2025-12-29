<?php

namespace Modules\Crm\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CrmTicketsSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $faker = \Faker\Factory::create('vi_VN');
    $list = [];
    
    $statuses = ['NEW', 'OPEN', 'IN_PROGRESS', 'PENDING_CUSTOMER', 'PENDING_AGENT', 'RESOLVED', 'CLOSED'];
    $priorities = ['URGENT', 'HIGH', 'MEDIUM', 'LOW'];
    $channels = ['WEB', 'EMAIL', 'PHONE', 'CHAT', 'SOCIAL'];
    
    $subjects = [
      'Không thể đăng nhập vào hệ thống',
      'Lỗi thanh toán khi checkout',
      'Yêu cầu hỗ trợ cài đặt phần mềm',
      'Báo cáo lỗi hiển thị trên mobile',
      'Tư vấn nâng cấp gói dịch vụ',
      'Khiếu nại về thái độ nhân viên',
      'Hệ thống chạy chậm vào giờ cao điểm',
      'Yêu cầu thêm tính năng xuất báo cáo',
      'Lỗi gửi email thông báo',
      'Cần hướng dẫn sử dụng module CRM',
      'Không nhận được hóa đơn điện tử',
      'Yêu cầu reset mật khẩu',
      'Lỗi upload file lớn hơn 10MB',
      'Cần tích hợp với API bên thứ ba',
      'Báo giá cho doanh nghiệp 100 users',
      'Lỗi hiển thị tiếng Việt có dấu',
      'Khiếu nại về chất lượng sản phẩm',
      'Yêu cầu đào tạo cho nhân viên mới',
      'Lỗi kết nối database',
      'Cần hỗ trợ migrate dữ liệu từ hệ thống cũ',
    ];

    for ($i = 1; $i <= 20; $i++) {
      $categoryId = $faker->numberBetween(1, 8);
      $priority = $faker->randomElement($priorities);
      $status = $faker->randomElement($statuses);
      $customerId = $faker->numberBetween(1, 20);
      $channel = $faker->randomElement($channels);
      $createdAt = now()->subDays($faker->numberBetween(1, 30));
      
      // Calculate SLA times based on priority
      $firstResponseMinutes = match($priority) {
        'URGENT' => 15,
        'HIGH' => 60,
        'MEDIUM' => 240,
        'LOW' => 240,
      };
      
      $resolutionMinutes = match($priority) {
        'URGENT' => 120,
        'HIGH' => 480,
        'MEDIUM' => 1440,
        'LOW' => 1440,
      };
      
      $firstResponseDue = $createdAt->copy()->addMinutes($firstResponseMinutes);
      $resolutionDue = $createdAt->copy()->addMinutes($resolutionMinutes);
      
      // First response
      $firstResponseAt = null;
      $firstResponseBreached = false;
      if (in_array($status, ['OPEN', 'IN_PROGRESS', 'PENDING_CUSTOMER', 'PENDING_AGENT', 'RESOLVED', 'CLOSED'])) {
        $responseDelay = $faker->numberBetween(5, $firstResponseMinutes + 30);
        $firstResponseAt = $createdAt->copy()->addMinutes($responseDelay);
        $firstResponseBreached = $responseDelay > $firstResponseMinutes;
      }
      
      // Resolution
      $resolvedAt = null;
      $resolutionBreached = false;
      if (in_array($status, ['RESOLVED', 'CLOSED'])) {
        $resolutionDelay = $faker->numberBetween($firstResponseMinutes, $resolutionMinutes + 120);
        $resolvedAt = $createdAt->copy()->addMinutes($resolutionDelay);
        $resolutionBreached = $resolutionDelay > $resolutionMinutes;
      }
      
      // Closed
      $closedAt = null;
      if ($status === 'CLOSED') {
        $closedAt = $resolvedAt ? $resolvedAt->copy()->addHours($faker->numberBetween(1, 24)) : null;
      }
      
      // Messages count
      $totalMessages = match($status) {
        'NEW' => 1,
        'OPEN' => $faker->numberBetween(1, 3),
        'IN_PROGRESS' => $faker->numberBetween(2, 8),
        'PENDING_CUSTOMER' => $faker->numberBetween(2, 5),
        'PENDING_AGENT' => $faker->numberBetween(3, 6),
        'RESOLVED' => $faker->numberBetween(3, 10),
        'CLOSED' => $faker->numberBetween(3, 15),
      };
      
      $lastMessageBy = $status === 'PENDING_CUSTOMER' ? 'AGENT' : 'CUSTOMER';
      $lastMessageAt = $status === 'NEW' ? $createdAt : $createdAt->copy()->addHours($faker->numberBetween(1, 48));
      
      $row = [
        'ticket_code' => 'TKT-' . str_pad($i, 5, '0', STR_PAD_LEFT),
        'subject' => $subjects[$i - 1],
        'description' => $faker->paragraph(3),
        'status' => $status,
        'priority' => $priority,
        'category_id' => $categoryId,
        'customer_id' => $customerId,
        'contact_id' => null,
        'guest_name' => null,
        'guest_email' => null,
        'guest_phone' => null,
        'assignee_id' => in_array($status, ['NEW']) ? null : 1,
        'team_id' => null,
        'first_response_at' => $firstResponseAt,
        'first_response_due' => $firstResponseDue,
        'first_response_breached' => $firstResponseBreached,
        'resolution_due' => $resolutionDue,
        'resolved_at' => $resolvedAt,
        'resolution_breached' => $resolutionBreached,
        'reopen_count' => $faker->boolean(20) ? $faker->numberBetween(1, 2) : 0,
        'last_reopened_at' => null,
        'last_reopened_by' => null,
        'channel' => $channel,
        'source_type' => null,
        'source_id' => null,
        'is_rated' => $status === 'CLOSED' ? $faker->boolean(70) : false,
        'rated_at' => $status === 'CLOSED' && $faker->boolean(70) ? $closedAt : null,
        'internal_notes' => $faker->boolean(30) ? $faker->sentence() : null,
        'tags' => null,
        'custom_fields' => null,
        'total_messages' => $totalMessages,
        'last_message_at' => $lastMessageAt,
        'last_message_by' => $lastMessageBy,
        'auto_close_at' => $status === 'RESOLVED' ? $resolvedAt->copy()->addHours(48) : null,
        'closed_at' => $closedAt,
        'closed_by' => $closedAt ? 1 : null,
        'created_at' => $createdAt,
        'updated_at' => $lastMessageAt,
        'created_by_id' => 1,
        'updated_by_id' => 1,
      ];
      
      array_push($list, $row);
    }

    DB::table('crm_tickets')->insert($list);
  }
}
