<?php

namespace Modules\Crm\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CrmTicketCannedResponsesSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $responses = [
      [
        'title' => 'Chào mừng khách hàng',
        'shortcut' => '/hello',
        'content' => '<p>Xin chào {{customer_name}},</p><p>Cảm ơn bạn đã liên hệ với chúng tôi. Chúng tôi đã nhận được yêu cầu hỗ trợ của bạn và sẽ phản hồi trong thời gian sớm nhất.</p><p>Trân trọng,<br>{{agent_name}}</p>',
        'content_format' => 'HTML',
        'category_id' => null,
        'scope' => 'GLOBAL',
        'language' => 'vi',
        'status' => 'ACTIVE',
        'is_favorite' => true,
        'display_order' => 1,
      ],
      [
        'title' => 'Yêu cầu thêm thông tin',
        'shortcut' => '/moreinfo',
        'content' => '<p>Xin chào {{customer_name}},</p><p>Để chúng tôi có thể hỗ trợ bạn tốt hơn, vui lòng cung cấp thêm các thông tin sau:</p><ul><li>Ảnh chụp màn hình lỗi</li><li>Thời gian xảy ra lỗi</li><li>Các bước bạn đã thực hiện</li></ul><p>Cảm ơn bạn!</p>',
        'content_format' => 'HTML',
        'category_id' => 1, // Tech Support
        'scope' => 'GLOBAL',
        'language' => 'vi',
        'status' => 'ACTIVE',
        'is_favorite' => true,
        'display_order' => 2,
      ],
      [
        'title' => 'Xác nhận đã nhận bug',
        'shortcut' => '/bugack',
        'content' => '<p>Xin chào {{customer_name}},</p><p>Cảm ơn bạn đã báo cáo lỗi. Chúng tôi đã ghi nhận và chuyển cho đội kỹ thuật xem xét.</p><p>Mã lỗi: <strong>{{ticket_code}}</strong></p><p>Chúng tôi sẽ cập nhật tiến độ sớm nhất có thể.</p><p>Trân trọng!</p>',
        'content_format' => 'HTML',
        'category_id' => 2, // Bug Report
        'scope' => 'GLOBAL',
        'language' => 'vi',
        'status' => 'ACTIVE',
        'is_favorite' => true,
        'display_order' => 3,
      ],
      [
        'title' => 'Đã giải quyết vấn đề',
        'shortcut' => '/resolved',
        'content' => '<p>Xin chào {{customer_name}},</p><p>Chúng tôi đã giải quyết vấn đề của bạn. Vui lòng kiểm tra và cho chúng tôi biết nếu bạn cần hỗ trợ thêm.</p><p>Nếu vấn đề đã được giải quyết hoàn toàn, vui lòng đánh giá chất lượng dịch vụ của chúng tôi.</p><p>Cảm ơn bạn!</p>',
        'content_format' => 'HTML',
        'category_id' => null,
        'scope' => 'GLOBAL',
        'language' => 'vi',
        'status' => 'ACTIVE',
        'is_favorite' => true,
        'display_order' => 4,
      ],
      [
        'title' => 'Hướng dẫn reset mật khẩu',
        'shortcut' => '/resetpass',
        'content' => '<p>Xin chào {{customer_name}},</p><p>Để reset mật khẩu, vui lòng làm theo các bước sau:</p><ol><li>Truy cập trang đăng nhập</li><li>Click vào "Quên mật khẩu"</li><li>Nhập email đăng ký của bạn</li><li>Kiểm tra email và làm theo hướng dẫn</li></ol><p>Nếu bạn không nhận được email, vui lòng kiểm tra thư mục spam hoặc liên hệ lại với chúng tôi.</p>',
        'content_format' => 'HTML',
        'category_id' => 4, // Account
        'scope' => 'GLOBAL',
        'language' => 'vi',
        'status' => 'ACTIVE',
        'is_favorite' => false,
        'display_order' => 5,
      ],
      [
        'title' => 'Xác nhận thanh toán',
        'shortcut' => '/payment',
        'content' => '<p>Xin chào {{customer_name}},</p><p>Chúng tôi đã nhận được thanh toán của bạn.</p><p><strong>Mã giao dịch:</strong> {{transaction_code}}<br><strong>Số tiền:</strong> {{amount}}<br><strong>Ngày thanh toán:</strong> {{payment_date}}</p><p>Hóa đơn điện tử đã được gửi đến email của bạn.</p><p>Cảm ơn bạn!</p>',
        'content_format' => 'HTML',
        'category_id' => 3, // Billing
        'scope' => 'GLOBAL',
        'language' => 'vi',
        'status' => 'ACTIVE',
        'is_favorite' => false,
        'display_order' => 6,
      ],
      [
        'title' => 'Đang xử lý khiếu nại',
        'shortcut' => '/complaint',
        'content' => '<p>Kính gửi {{customer_name}},</p><p>Chúng tôi rất tiếc về trải nghiệm không tốt của bạn. Khiếu nại của bạn đang được xem xét bởi bộ phận quản lý.</p><p>Chúng tôi cam kết sẽ phản hồi trong vòng 24 giờ.</p><p>Mã khiếu nại: <strong>{{ticket_code}}</strong></p><p>Xin lỗi vì sự bất tiện này.</p>',
        'content_format' => 'HTML',
        'category_id' => 6, // Complaint
        'scope' => 'GLOBAL',
        'language' => 'vi',
        'status' => 'ACTIVE',
        'is_favorite' => true,
        'display_order' => 7,
      ],
      [
        'title' => 'Tư vấn sản phẩm',
        'shortcut' => '/product',
        'content' => '<p>Xin chào {{customer_name}},</p><p>Cảm ơn bạn quan tâm đến sản phẩm của chúng tôi.</p><p>Để tư vấn chính xác nhất, vui lòng cho chúng tôi biết:</p><ul><li>Nhu cầu sử dụng của bạn</li><li>Số lượng người dùng dự kiến</li><li>Ngân sách dự kiến</li><li>Thời gian triển khai mong muốn</li></ul><p>Chúng tôi sẽ gửi báo giá chi tiết cho bạn.</p>',
        'content_format' => 'HTML',
        'category_id' => 8, // Sales
        'scope' => 'GLOBAL',
        'language' => 'vi',
        'status' => 'ACTIVE',
        'is_favorite' => false,
        'display_order' => 8,
      ],
      [
        'title' => 'Đóng ticket - Không phản hồi',
        'shortcut' => '/noresponse',
        'content' => '<p>Xin chào {{customer_name}},</p><p>Chúng tôi chưa nhận được phản hồi từ bạn trong 3 ngày qua.</p><p>Chúng tôi sẽ tạm đóng yêu cầu này. Nếu bạn vẫn cần hỗ trợ, vui lòng mở lại hoặc tạo yêu cầu mới.</p><p>Cảm ơn bạn!</p>',
        'content_format' => 'HTML',
        'category_id' => null,
        'scope' => 'GLOBAL',
        'language' => 'vi',
        'status' => 'ACTIVE',
        'is_favorite' => false,
        'display_order' => 9,
      ],
      [
        'title' => 'Đang chuyển cho chuyên gia',
        'shortcut' => '/escalate',
        'content' => '<p>Xin chào {{customer_name}},</p><p>Vấn đề của bạn cần được xem xét kỹ hơn. Chúng tôi đang chuyển yêu cầu này cho chuyên gia kỹ thuật cao cấp.</p><p>Họ sẽ liên hệ với bạn trong thời gian sớm nhất.</p><p>Cảm ơn sự kiên nhẫn của bạn!</p>',
        'content_format' => 'HTML',
        'category_id' => 1, // Tech Support
        'scope' => 'GLOBAL',
        'language' => 'vi',
        'status' => 'ACTIVE',
        'is_favorite' => false,
        'display_order' => 10,
      ],
    ];

    $list = [];
    foreach ($responses as $response) {
      $list[] = array_merge($response, [
        'team_id' => null,
        'user_id' => null,
        'available_variables' => json_encode([
          'customer_name' => 'Tên khách hàng',
          'agent_name' => 'Tên nhân viên',
          'ticket_code' => 'Mã ticket',
          'transaction_code' => 'Mã giao dịch',
          'amount' => 'Số tiền',
          'payment_date' => 'Ngày thanh toán',
        ]),
        'usage_count' => 0,
        'last_used_at' => null,
        'tags' => null,
        'has_attachments' => false,
        'attachments' => null,
        'created_at' => now(),
        'updated_at' => now(),
        'created_by_id' => 1,
      ]);
    }

    DB::table('crm_ticket_canned_responses')->insert($list);
  }
}
