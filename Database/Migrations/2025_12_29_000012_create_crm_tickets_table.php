<?php

use Modules\Core\Database\Migrations\Base\BaseMigration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Core\Enums\ControlTypeEnum;

return new class extends BaseMigration
{
  protected $table = 'crm_tickets';

  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create($this->table, function (Blueprint $table) {
      // Primary key
      $table->bigIncrements('id')->comment('ID|' . ControlTypeEnum::NUMBER->value);

      // Basic info
      $table->string('ticket_code', 50)->unique()->comment('Mã ticket|' . ControlTypeEnum::TEXT->value);
      $table->string('subject', 500)->comment('Tiêu đề|' . ControlTypeEnum::TEXT->value);
      $table->text('description')->nullable()->comment('Mô tả chi tiết|' . ControlTypeEnum::TEXTAREA->value);

      // Status & Priority
      $table->string('status', 50)->default('NEW')->comment('Trạng thái|' . ControlTypeEnum::ENUM->value . '#NEW: Mới, #OPEN: Đang mở, #IN_PROGRESS: Đang xử lý, #PENDING_CUSTOMER: Chờ khách hàng, #PENDING_AGENT: Chờ nhân viên, #RESOLVED: Đã giải quyết, #CLOSED: Đã đóng, #CANCELLED: Đã hủy');
      $table->string('priority', 20)->default('MEDIUM')->comment('Mức ưu tiên|' . ControlTypeEnum::ENUM->value . '#URGENT: Khẩn cấp, #HIGH: Cao, #MEDIUM: Trung bình, #LOW: Thấp');

      // Category
      $table->bigInteger('category_id')->unsigned()->nullable()->comment('Danh mục|select[id,category_name]');
      $table->foreign('category_id')->references('id')->on('crm_ticket_categories')->onDelete('set null');

      // Customer info
      $table->bigInteger('customer_id')->unsigned()->nullable()->comment('Khách hàng|select[id,customer_name]');
      $table->foreign('customer_id')->references('id')->on('crm_customers')->onDelete('set null');

      $table->bigInteger('contact_id')->unsigned()->nullable()->comment('Người liên hệ|select[id,full_name]');
      $table->foreign('contact_id')->references('id')->on('crm_contacts')->onDelete('set null');

      // Guest customer (for non-registered users)
      $table->string('guest_name', 255)->nullable()->comment('Tên khách (chưa đăng ký)|' . ControlTypeEnum::TEXT->value);
      $table->string('guest_email', 255)->nullable()->comment('Email khách|' . ControlTypeEnum::TEXT->value);
      $table->string('guest_phone', 50)->nullable()->comment('SĐT khách|' . ControlTypeEnum::TEXT->value);

      // Assignment
      $table->bigInteger('assignee_id')->unsigned()->nullable()->comment('Người xử lý|select[id,full_name]');
      $table->foreign('assignee_id')->references('id')->on('acl_users')->onDelete('set null');

      $table->bigInteger('team_id')->unsigned()->nullable()->comment('Nhóm xử lý|select[id,name]');
      // $table->foreign('team_id')->references('id')->on('crm_teams')->onDelete('set null');

      // SLA tracking
      $table->timestamp('first_response_at')->nullable()->comment('Thời gian phản hồi đầu tiên|datetime');
      $table->timestamp('first_response_due')->nullable()->comment('Hạn phản hồi đầu tiên|datetime');
      $table->boolean('first_response_breached')->nullable()->default(false)->comment('Vi phạm SLA phản hồi|' . ControlTypeEnum::CHECKBOX->value);

      $table->timestamp('resolution_due')->nullable()->comment('Hạn giải quyết|datetime');
      $table->timestamp('resolved_at')->nullable()->comment('Thời gian giải quyết|datetime');
      $table->boolean('resolution_breached')->nullable()->default(false)->comment('Vi phạm SLA giải quyết|' . ControlTypeEnum::CHECKBOX->value);

      // Re-open tracking
      $table->integer('reopen_count')->nullable()->default(0)->comment('Số lần mở lại|' . ControlTypeEnum::NUMBER->value);
      $table->timestamp('last_reopened_at')->nullable()->comment('Lần mở lại cuối|datetime');
      $table->bigInteger('last_reopened_by')->unsigned()->nullable()->comment('Người mở lại cuối');

      // Channel
      $table->string('channel', 50)->default('WEB')->comment('Kênh tiếp nhận|' . ControlTypeEnum::ENUM->value . '#WEB: Website, #EMAIL: Email, #PHONE: Điện thoại, #CHAT: Chat, #SOCIAL: Mạng xã hội, #MOBILE_APP: Ứng dụng mobile');

      // Source tracking
      $table->string('source_type', 100)->nullable()->comment('Loại nguồn|' . ControlTypeEnum::TEXT->value);
      $table->bigInteger('source_id')->unsigned()->nullable()->comment('ID nguồn|' . ControlTypeEnum::NUMBER->value);

      // Satisfaction
      $table->boolean('is_rated')->nullable()->default(false)->comment('Đã đánh giá|' . ControlTypeEnum::CHECKBOX->value);
      $table->timestamp('rated_at')->nullable()->comment('Thời gian đánh giá|datetime');

      // Meta
      $table->text('internal_notes')->nullable()->comment('Ghi chú nội bộ|' . ControlTypeEnum::TEXTAREA->value);
      $table->string('tags', 500)->nullable()->comment('Tags|' . ControlTypeEnum::TEXT->value);
      $table->json('custom_fields')->nullable()->comment('Trường tùy chỉnh');

      // Tracking
      $table->integer('total_messages')->nullable()->default(0)->comment('Tổng số tin nhắn|' . ControlTypeEnum::NUMBER->value);
      $table->timestamp('last_message_at')->nullable()->comment('Tin nhắn cuối|datetime');
      $table->string('last_message_by', 50)->nullable()->comment('Người gửi cuối|' . ControlTypeEnum::ENUM->value . '#CUSTOMER: Khách hàng, #AGENT: Nhân viên');

      // Auto-close
      $table->timestamp('auto_close_at')->nullable()->comment('Tự động đóng lúc|datetime');

      // Important dates
      $table->timestamp('closed_at')->nullable()->comment('Thời gian đóng|datetime');
      $table->bigInteger('closed_by')->unsigned()->nullable()->comment('Người đóng');

      // Log columns
      $this->addLogColumns($table);

      // Indexes
      $table->index('status');
      $table->index('priority');
      $table->index(['customer_id', 'status']);
      $table->index(['assignee_id', 'status']);
      $table->index('first_response_due');
      $table->index('resolution_due');
    });

    $this->AddTableComment('Ticket hỗ trợ khách hàng');
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists($this->table);
  }
};
