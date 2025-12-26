<?php

use Modules\Core\Database\Migrations\Base\BaseMigration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Core\Enums\ControlTypeEnum;

return new class extends BaseMigration
{
  protected $table = 'crm_activities';

  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create($this->table, function (Blueprint $table) {
      // Primary key
      $table->bigIncrements('id')->comment('ID|' . ControlTypeEnum::NUMBER->value);

      // Basic info
      $table->string('activity_type', 50)->comment('Loại hoạt động|' . ControlTypeEnum::ENUM->value . '#CALL: Gọi điện, #EMAIL: Email, #MEETING: Cuộc họp, #TASK: Công việc, #NOTE: Ghi chú, #SMS: SMS, #SOCIAL: Mạng xã hội, #VISIT: Thăm viếng, #DEMO: Demo, #OTHER: Khác');
      $table->string('activity_subject', 500)->comment('Tiêu đề|' . ControlTypeEnum::TEXT->value);
      $table->text('activity_content')->nullable()->comment('Nội dung|' . ControlTypeEnum::TEXTAREA->value);
      $table->string('activity_status', 50)->default('PLANNED')->comment('Trạng thái|' . ControlTypeEnum::ENUM->value . '#PLANNED: Dự kiến, #IN_PROGRESS: Đang thực hiện, #COMPLETED: Hoàn thành, #CANCELLED: Hủy, #DEFERRED: Trì hoãn');
      $table->string('activity_priority', 20)->nullable()->comment('Ưu tiên|' . ControlTypeEnum::ENUM->value . '#HIGH: Cao, #MEDIUM: Trung bình, #LOW: Thấp');
      $table->string('activity_result', 100)->nullable()->comment('Kết quả|' . ControlTypeEnum::ENUM->value . '#SUCCESSFUL: Thành công, #UNSUCCESSFUL: Thất bại, #FOLLOW_UP_REQUIRED: Cần follow-up, #NO_ANSWER: Không trả lời, #LEFT_MESSAGE: Để lời nhắn');
      $table->string('activity_direction', 20)->nullable()->comment('Hướng|' . ControlTypeEnum::ENUM->value . '#INBOUND: Vào, #OUTBOUND: Ra');

      // Schedule
      $table->timestamp('scheduled_start')->nullable()->comment('Thời gian bắt đầu dự kiến|datetime');
      $table->timestamp('scheduled_end')->nullable()->comment('Thời gian kết thúc dự kiến|datetime');
      $table->timestamp('actual_start')->nullable()->comment('Thời gian bắt đầu thực tế|datetime');
      $table->timestamp('actual_end')->nullable()->comment('Thời gian kết thúc thực tế|datetime');
      $table->integer('duration_minutes')->nullable()->comment('Thời lượng (phút)|' . ControlTypeEnum::NUMBER->value);

      // Reminder
      $table->timestamp('reminder_datetime')->nullable()->comment('Thời gian nhắc nhở|datetime');
      $table->boolean('reminder_sent')->nullable()->default(false)->comment('Đã gửi nhắc nhở|' . ControlTypeEnum::CHECKBOX->value);

      // Location/Meeting
      $table->string('location', 500)->nullable()->comment('Địa điểm|' . ControlTypeEnum::TEXT->value);
      $table->string('meeting_link', 500)->nullable()->comment('Link meeting|' . ControlTypeEnum::TEXT->value);

      // Call/Phone
      $table->string('phone_number', 50)->nullable()->comment('Số điện thoại|' . ControlTypeEnum::TEXT->value);

      // Email
      $table->string('email_to', 255)->nullable()->comment('Gửi đến|' . ControlTypeEnum::TEXT->value);
      $table->string('email_cc', 500)->nullable()->comment('CC|' . ControlTypeEnum::TEXT->value);
      $table->string('email_subject', 500)->nullable()->comment('Tiêu đề email|' . ControlTypeEnum::TEXT->value);
      $table->boolean('email_opened')->nullable()->default(false)->comment('Email đã mở|' . ControlTypeEnum::CHECKBOX->value);
      $table->timestamp('email_opened_at')->nullable()->comment('Thời gian mở email|datetime');
      $table->boolean('email_clicked')->nullable()->default(false)->comment('Email đã click|' . ControlTypeEnum::CHECKBOX->value);

      // Attachments
      $table->text('attachments')->nullable()->comment('File đính kèm|' . ControlTypeEnum::TEXT->value);
      $table->string('mentioned_users', 500)->nullable()->comment('Người được mention|' . ControlTypeEnum::TEXT->value);

      // Meta
      $table->string('tags', 500)->nullable()->comment('Tags|' . ControlTypeEnum::TEXT->value);
      $table->boolean('is_private')->nullable()->default(false)->comment('Riêng tư|' . ControlTypeEnum::CHECKBOX->value);
      $table->boolean('is_pinned')->nullable()->default(false)->comment('Ghim|' . ControlTypeEnum::CHECKBOX->value);
      $table->string('next_action', 500)->nullable()->comment('Hành động tiếp theo|' . ControlTypeEnum::TEXT->value);
      $table->timestamp('next_action_date')->nullable()->comment('Ngày hành động tiếp theo|datetime');

      // Foreign keys
      $table->bigInteger('customer_id')->unsigned()->nullable()->comment('Khách hàng|select[id,customer_name]');
      $table->foreign('customer_id')->references('id')->on('crm_customers')->onDelete('set null');

      $table->bigInteger('contact_id')->unsigned()->nullable()->comment('Người liên hệ|select[id,full_name]');
      $table->foreign('contact_id')->references('id')->on('crm_contacts')->onDelete('set null');

      $table->bigInteger('lead_id')->unsigned()->nullable()->comment('Lead|select[id,full_name]');
      $table->foreign('lead_id')->references('id')->on('crm_leads')->onDelete('set null');

      $table->bigInteger('opportunity_id')->unsigned()->nullable()->comment('Cơ hội|select[id,opportunity_name]');
      $table->foreign('opportunity_id')->references('id')->on('crm_opportunities')->onDelete('set null');

      $table->bigInteger('assigned_to_id')->unsigned()->nullable()->comment('Giao cho|select[id,full_name]');
      $table->foreign('assigned_to_id')->references('id')->on('acl_users')->onDelete('set null');

      // Log columns
      $this->addLogColumns($table);
    });

    $this->AddTableComment('Hoạt động CRM');
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists($this->table);
  }
};
