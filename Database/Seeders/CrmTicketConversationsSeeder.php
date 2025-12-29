<?php

namespace Modules\Crm\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CrmTicketConversationsSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $faker = \Faker\Factory::create('vi_VN');
    $list = [];
    
    $customerMessages = [
      'Chào anh/chị, tôi đang gặp vấn đề với hệ thống.',
      'Em không thể đăng nhập được. Hệ thống báo sai mật khẩu mặc dù em chắc chắn nhập đúng.',
      'Khi em thanh toán, hệ thống cứ báo lỗi. Em đã thử nhiều lần rồi.',
      'Anh chị có thể hỗ trợ em cài đặt không ạ?',
      'Em cần được tư vấn thêm về gói dịch vụ.',
      'Ứng dụng trên điện thoại của em hiển thị bị lỗi.',
      'Em cần báo giá chi tiết cho công ty em.',
      'Có thể giải thích rõ hơn về cách sử dụng tính năng này không ạ?',
      'Vấn đề vẫn chưa được giải quyết. Em cần hỗ trợ gấp.',
      'Cảm ơn anh/chị đã hỗ trợ. Bây giờ đã ok rồi ạ.',
    ];
    
    $agentReplies = [
      'Chào bạn, cảm ơn bạn đã liên hệ. Chúng tôi sẽ kiểm tra và hỗ trợ bạn ngay.',
      'Vui lòng thử reset mật khẩu theo hướng dẫn tôi gửi bên dưới nhé.',
      'Tôi đã kiểm tra và thấy vấn đề. Chúng tôi đang xử lý và sẽ cập nhật cho bạn sớm.',
      'Bạn có thể cung cấp thêm ảnh chụp màn hình lỗi được không?',
      'Tôi đã chuyển yêu cầu của bạn cho bộ phận kỹ thuật. Họ sẽ liên hệ trong vòng 2 giờ.',
      'Vấn đề đã được khắc phục. Vui lòng thử lại và cho tôi biết kết quả nhé.',
      'Tôi đã gửi báo giá chi tiết vào email của bạn. Vui lòng kiểm tra.',
      'Đây là hướng dẫn chi tiết: [link tài liệu]',
      'Rất xin lỗi về sự bất tiện này. Chúng tôi đang ưu tiên xử lý.',
      'Cảm ơn bạn đã xác nhận. Rất vui được hỗ trợ bạn!',
    ];
    
    $internalNotes = [
      '[Internal] Đã kiểm tra log, phát hiện lỗi ở database connection.',
      '[Internal] Cần escalate cho senior dev.',
      '[Internal] Khách hàng VIP, ưu tiên xử lý.',
      '[Internal] Đã contact team payment để fix.',
      '[Internal] Bug đã được fix ở version mới, hướng dẫn khách update.',
      '[Internal] Đã test trên môi trường staging, ok.',
      '[Internal] Chờ approval từ manager về báo giá.',
      '[Internal] Khách yêu cầu demo trực tiếp.',
    ];
    
    // Get all tickets
    $tickets = DB::table('crm_tickets')->select('id', 'total_messages', 'status', 'created_at')->get();
    
    foreach ($tickets as $ticket) {
      $messageCount = $ticket->total_messages;
      $currentTime = \Carbon\Carbon::parse($ticket->created_at);
      
      for ($i = 0; $i < $messageCount; $i++) {
        $isFirstMessage = ($i === 0);
        $isAgentMessage = ($i % 2 === 1 && $i > 0);
        $isInternalNote = (!$isFirstMessage && $faker->boolean(15));
        
        if ($isFirstMessage) {
          // First message from customer
          $message = $customerMessages[$faker->numberBetween(0, count($customerMessages) - 1)];
          $type = 'PUBLIC_REPLY';
          $senderType = 'CUSTOMER';
          $userId = null;
        } elseif ($isInternalNote) {
          // Internal note from agent
          $message = $internalNotes[$faker->numberBetween(0, count($internalNotes) - 1)];
          $type = 'INTERNAL_NOTE';
          $senderType = 'AGENT';
          $userId = 1;
        } elseif ($isAgentMessage) {
          // Reply from agent
          $message = $agentReplies[$faker->numberBetween(0, count($agentReplies) - 1)];
          $type = 'PUBLIC_REPLY';
          $senderType = 'AGENT';
          $userId = 1;
        } else {
          // Follow-up from customer
          $message = $customerMessages[$faker->numberBetween(0, count($customerMessages) - 1)];
          $type = 'PUBLIC_REPLY';
          $senderType = 'CUSTOMER';
          $userId = null;
        }
        
        // Add some delay between messages
        if ($i > 0) {
          $currentTime = $currentTime->copy()->addMinutes($faker->numberBetween(10, 360));
        }
        
        $hasAttachments = $faker->boolean(20);
        
        $row = [
          'ticket_id' => $ticket->id,
          'user_id' => $userId,
          'message' => $message,
          'message_format' => 'PLAIN',
          'type' => $type,
          'sender_type' => $senderType,
          'email_message_id' => null,
          'sent_via_email' => $faker->boolean(30),
          'email_sent_at' => $faker->boolean(30) ? $currentTime : null,
          'has_attachments' => $hasAttachments,
          'attachment_count' => $hasAttachments ? $faker->numberBetween(1, 3) : 0,
          'is_read' => $type === 'INTERNAL_NOTE' ? true : $faker->boolean(80),
          'read_at' => $faker->boolean(80) ? $currentTime->copy()->addMinutes($faker->numberBetween(5, 60)) : null,
          'canned_response_id' => ($isAgentMessage && $faker->boolean(30)) ? $faker->numberBetween(1, 10) : null,
          'metadata' => null,
          'created_at' => $currentTime,
          'updated_at' => $currentTime,
          'created_by_id' => 1,
        ];
        
        array_push($list, $row);
      }
    }

    DB::table('crm_ticket_conversations')->insert($list);
  }
}
