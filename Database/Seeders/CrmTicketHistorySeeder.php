<?php

namespace Modules\Crm\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CrmTicketHistorySeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $faker = \Faker\Factory::create('vi_VN');
    $list = [];
    
    // Get all tickets
    $tickets = DB::table('crm_tickets')
      ->select('id', 'created_at', 'status', 'priority', 'assignee_id', 'resolved_at', 'closed_at')
      ->get();
    
    foreach ($tickets as $ticket) {
      $currentTime = \Carbon\Carbon::parse($ticket->created_at);
      
      // 1. Ticket created
      $list[] = [
        'ticket_id' => $ticket->id,
        'actor_id' => null,
        'actor_type' => 'SYSTEM',
        'actor_name' => 'System',
        'action' => 'Ticket được tạo',
        'action_type' => 'CREATE',
        'field_name' => null,
        'old_value' => null,
        'new_value' => null,
        'description' => 'Ticket mới được tạo từ kênh web',
        'ip_address' => $faker->ipv4(),
        'user_agent' => $faker->userAgent(),
        'metadata' => null,
        'event_category' => 'TICKET',
        'is_visible_to_customer' => true,
        'created_at' => $currentTime,
        'created_by' => null,
      ];
      
      // 2. Status changes
      if (in_array($ticket->status, ['OPEN', 'IN_PROGRESS', 'PENDING_CUSTOMER', 'PENDING_AGENT', 'RESOLVED', 'CLOSED'])) {
        $currentTime = $currentTime->copy()->addMinutes($faker->numberBetween(5, 30));
        $list[] = [
          'ticket_id' => $ticket->id,
          'actor_id' => 1,
          'actor_type' => 'USER',
          'actor_name' => 'Admin',
          'action' => 'Thay đổi trạng thái từ NEW sang OPEN',
          'action_type' => 'STATUS_CHANGE',
          'field_name' => 'status',
          'old_value' => 'NEW',
          'new_value' => 'OPEN',
          'description' => 'Ticket đã được mở và bắt đầu xử lý',
          'ip_address' => $faker->ipv4(),
          'user_agent' => $faker->userAgent(),
          'metadata' => null,
          'event_category' => 'TICKET',
          'is_visible_to_customer' => true,
          'created_at' => $currentTime,
          'created_by' => 1,
        ];
      }
      
      // 3. Assignment
      if ($ticket->assignee_id) {
        $currentTime = $currentTime->copy()->addMinutes($faker->numberBetween(2, 10));
        $list[] = [
          'ticket_id' => $ticket->id,
          'actor_id' => 1,
          'actor_type' => 'USER',
          'actor_name' => 'Admin',
          'action' => 'Gán ticket cho nhân viên',
          'action_type' => 'ASSIGN',
          'field_name' => 'assignee_id',
          'old_value' => null,
          'new_value' => '1',
          'description' => 'Ticket được gán cho Admin',
          'ip_address' => $faker->ipv4(),
          'user_agent' => $faker->userAgent(),
          'metadata' => null,
          'event_category' => 'ASSIGNMENT',
          'is_visible_to_customer' => true,
          'created_at' => $currentTime,
          'created_by' => 1,
        ];
      }
      
      // 4. Priority change (random)
      if ($faker->boolean(30)) {
        $currentTime = $currentTime->copy()->addMinutes($faker->numberBetween(10, 60));
        $oldPriority = 'MEDIUM';
        $list[] = [
          'ticket_id' => $ticket->id,
          'actor_id' => 1,
          'actor_type' => 'USER',
          'actor_name' => 'Admin',
          'action' => 'Thay đổi mức ưu tiên từ ' . $oldPriority . ' sang ' . $ticket->priority,
          'action_type' => 'UPDATE',
          'field_name' => 'priority',
          'old_value' => $oldPriority,
          'new_value' => $ticket->priority,
          'description' => 'Cập nhật mức ưu tiên ticket',
          'ip_address' => $faker->ipv4(),
          'user_agent' => $faker->userAgent(),
          'metadata' => null,
          'event_category' => 'TICKET',
          'is_visible_to_customer' => true,
          'created_at' => $currentTime,
          'created_by' => 1,
        ];
      }
      
      // 5. Internal note (random)
      if ($faker->boolean(40)) {
        $currentTime = $currentTime->copy()->addMinutes($faker->numberBetween(30, 180));
        $list[] = [
          'ticket_id' => $ticket->id,
          'actor_id' => 1,
          'actor_type' => 'USER',
          'actor_name' => 'Admin',
          'action' => 'Thêm ghi chú nội bộ',
          'action_type' => 'COMMENT',
          'field_name' => null,
          'old_value' => null,
          'new_value' => null,
          'description' => 'Đã thêm ghi chú nội bộ về tiến độ xử lý',
          'ip_address' => $faker->ipv4(),
          'user_agent' => $faker->userAgent(),
          'metadata' => null,
          'event_category' => 'CONVERSATION',
          'is_visible_to_customer' => false,
          'created_at' => $currentTime,
          'created_by' => 1,
        ];
      }
      
      // 6. Resolved
      if ($ticket->resolved_at) {
        $currentTime = \Carbon\Carbon::parse($ticket->resolved_at);
        $list[] = [
          'ticket_id' => $ticket->id,
          'actor_id' => 1,
          'actor_type' => 'USER',
          'actor_name' => 'Admin',
          'action' => 'Đánh dấu là đã giải quyết',
          'action_type' => 'RESOLVE',
          'field_name' => 'status',
          'old_value' => 'IN_PROGRESS',
          'new_value' => 'RESOLVED',
          'description' => 'Ticket đã được giải quyết hoàn tất',
          'ip_address' => $faker->ipv4(),
          'user_agent' => $faker->userAgent(),
          'metadata' => null,
          'event_category' => 'TICKET',
          'is_visible_to_customer' => true,
          'created_at' => $currentTime,
          'created_by' => 1,
        ];
      }
      
      // 7. Closed
      if ($ticket->closed_at) {
        $currentTime = \Carbon\Carbon::parse($ticket->closed_at);
        $list[] = [
          'ticket_id' => $ticket->id,
          'actor_id' => 1,
          'actor_type' => 'USER',
          'actor_name' => 'Admin',
          'action' => 'Đóng ticket',
          'action_type' => 'CLOSE',
          'field_name' => 'status',
          'old_value' => 'RESOLVED',
          'new_value' => 'CLOSED',
          'description' => 'Ticket đã được đóng',
          'ip_address' => $faker->ipv4(),
          'user_agent' => $faker->userAgent(),
          'metadata' => null,
          'event_category' => 'TICKET',
          'is_visible_to_customer' => true,
          'created_at' => $currentTime,
          'created_by' => 1,
        ];
      }
    }

    DB::table('crm_ticket_history')->insert($list);
  }
}
