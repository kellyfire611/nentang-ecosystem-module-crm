<?php

use Modules\Core\Database\Migrations\Base\BaseMigration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Core\Enums\ControlTypeEnum;

return new class extends BaseMigration
{
  protected $table = 'crm_tasks';

  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create($this->table, function (Blueprint $table) {
      // Primary key
      $table->bigIncrements('id')->comment('ID|' . ControlTypeEnum::NUMBER->value);

      // Basic info
      $table->string('task_code', 50)->nullable()->comment('Mã task|' . ControlTypeEnum::TEXT->value);
      $table->string('task_subject', 500)->comment('Tiêu đề|' . ControlTypeEnum::TEXT->value);
      $table->text('task_description')->nullable()->comment('Mô tả|' . ControlTypeEnum::TEXTAREA->value);
      $table->string('task_type', 50)->comment('Loại task|' . ControlTypeEnum::ENUM->value . '#CALL: Gọi điện, #EMAIL: Email, #MEETING: Cuộc họp, #TODO: Việc làm, #FOLLOW_UP: Follow-up, #REMINDER: Nhắc nhở, #DEADLINE: Hạn chót, #OTHER: Khác');
      $table->string('task_status', 50)->default('NOT_STARTED')->comment('Trạng thái|' . ControlTypeEnum::ENUM->value . '#NOT_STARTED: Chưa bắt đầu, #IN_PROGRESS: Đang thực hiện, #COMPLETED: Hoàn thành, #WAITING: Chờ, #DEFERRED: Trì hoãn, #CANCELLED: Hủy');
      $table->string('task_priority', 20)->default('MEDIUM')->comment('Ưu tiên|' . ControlTypeEnum::ENUM->value . '#URGENT: Khẩn cấp, #HIGH: Cao, #MEDIUM: Trung bình, #LOW: Thấp');

      // Dates
      $table->timestamp('due_date')->nullable()->comment('Hạn hoàn thành|datetime');
      $table->timestamp('start_date')->nullable()->comment('Ngày bắt đầu|datetime');
      $table->timestamp('completed_date')->nullable()->comment('Ngày hoàn thành|datetime');

      // Reminder
      $table->timestamp('reminder_date')->nullable()->comment('Thời gian nhắc nhở|datetime');
      $table->boolean('reminder_sent')->nullable()->default(false)->comment('Đã gửi nhắc|' . ControlTypeEnum::CHECKBOX->value);

      // Recurring
      $table->boolean('is_recurring')->nullable()->default(false)->comment('Định kỳ|' . ControlTypeEnum::CHECKBOX->value);
      $table->string('recurrence_pattern', 100)->nullable()->comment('Mẫu lặp|' . ControlTypeEnum::ENUM->value . '#DAILY: Hàng ngày, #WEEKLY: Hàng tuần, #MONTHLY: Hàng tháng, #YEARLY: Hàng năm');
      $table->integer('recurrence_interval')->nullable()->comment('Khoảng lặp|' . ControlTypeEnum::NUMBER->value);
      $table->timestamp('recurrence_end_date')->nullable()->comment('Kết thúc lặp|datetime');

      // Subtask
      $table->bigInteger('parent_task_id')->unsigned()->nullable()->comment('Task cha');
      $table->foreign('parent_task_id')->references('id')->on($this->table)->onDelete('set null');

      // Progress
      $table->integer('progress_percent')->nullable()->default(0)->comment('Tiến độ (%)|' . ControlTypeEnum::NUMBER->value);
      $table->decimal('estimated_hours', 8, 2)->nullable()->comment('Thời gian ước tính|' . ControlTypeEnum::NUMBER->value);
      $table->decimal('actual_hours', 8, 2)->nullable()->comment('Thời gian thực tế|' . ControlTypeEnum::NUMBER->value);

      // Meta
      $table->text('notes')->nullable()->comment('Ghi chú|' . ControlTypeEnum::TEXTAREA->value);
      $table->string('tags', 500)->nullable()->comment('Tags|' . ControlTypeEnum::TEXT->value);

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

    $this->AddTableComment('Task/Công việc CRM');
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists($this->table);
  }
};
