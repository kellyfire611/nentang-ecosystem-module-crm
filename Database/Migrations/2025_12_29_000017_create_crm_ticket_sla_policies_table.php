<?php

use Modules\Core\Database\Migrations\Base\BaseMigration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Core\Enums\ControlTypeEnum;

return new class extends BaseMigration
{
  protected $table = 'crm_ticket_sla_policies';

  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create($this->table, function (Blueprint $table) {
      // Primary key
      $table->bigIncrements('id')->comment('ID|' . ControlTypeEnum::NUMBER->value);

      // Basic info
      $table->string('policy_name', 255)->comment('Tên chính sách|' . ControlTypeEnum::TEXT->value);
      $table->string('policy_code', 50)->unique()->comment('Mã chính sách|' . ControlTypeEnum::TEXT->value);
      $table->text('description')->nullable()->comment('Mô tả|' . ControlTypeEnum::TEXTAREA->value);

      // Status
      $table->string('status', 50)->default('ACTIVE')->comment('Trạng thái|' . ControlTypeEnum::ENUM->value . '#ACTIVE: Hoạt động, #INACTIVE: Không hoạt động, #DRAFT: Nháp');
      $table->boolean('is_default')->nullable()->default(false)->comment('Mặc định|' . ControlTypeEnum::CHECKBOX->value);

      // Priority
      $table->integer('priority_order')->nullable()->default(0)->comment('Thứ tự ưu tiên|' . ControlTypeEnum::NUMBER->value);

      // Conditions
      $table->json('conditions')->nullable()->comment('Điều kiện áp dụng');
      
      // Apply to
      $table->string('apply_to_priority', 500)->nullable()->comment('Áp dụng cho mức ưu tiên|' . ControlTypeEnum::TEXT->value);
      $table->string('apply_to_categories', 1000)->nullable()->comment('Áp dụng cho danh mục|' . ControlTypeEnum::TEXT->value);
      $table->string('apply_to_channels', 500)->nullable()->comment('Áp dụng cho kênh|' . ControlTypeEnum::TEXT->value);

      // SLA targets (in minutes)
      $table->integer('first_response_time')->nullable()->comment('Thời gian phản hồi đầu tiên (phút)|' . ControlTypeEnum::NUMBER->value);
      $table->integer('next_response_time')->nullable()->comment('Thời gian phản hồi tiếp theo (phút)|' . ControlTypeEnum::NUMBER->value);
      $table->integer('resolution_time')->nullable()->comment('Thời gian giải quyết (phút)|' . ControlTypeEnum::NUMBER->value);

      // Business hours
      $table->boolean('use_business_hours')->nullable()->default(true)->comment('Dùng giờ làm việc|' . ControlTypeEnum::CHECKBOX->value);
      $table->bigInteger('business_hours_id')->unsigned()->nullable()->comment('Giờ làm việc|select[id,name]');
      // $table->foreign('business_hours_id')->references('id')->on('crm_business_hours')->onDelete('set null');

      // Escalation rules
      $table->boolean('enable_escalation')->nullable()->default(false)->comment('Cho phép leo thang|' . ControlTypeEnum::CHECKBOX->value);
      $table->json('escalation_rules')->nullable()->comment('Quy tắc leo thang');

      // Escalation levels
      $table->integer('escalation_level_1_time')->nullable()->comment('Thời gian leo thang cấp 1 (phút)|' . ControlTypeEnum::NUMBER->value);
      $table->bigInteger('escalation_level_1_user_id')->unsigned()->nullable()->comment('Người nhận cấp 1|select[id,full_name]');
      $table->foreign('escalation_level_1_user_id')->references('id')->on('acl_users')->onDelete('set null');

      $table->integer('escalation_level_2_time')->nullable()->comment('Thời gian leo thang cấp 2 (phút)|' . ControlTypeEnum::NUMBER->value);
      $table->bigInteger('escalation_level_2_user_id')->unsigned()->nullable()->comment('Người nhận cấp 2|select[id,full_name]');
      $table->foreign('escalation_level_2_user_id')->references('id')->on('acl_users')->onDelete('set null');

      $table->integer('escalation_level_3_time')->nullable()->comment('Thời gian leo thang cấp 3 (phút)|' . ControlTypeEnum::NUMBER->value);
      $table->bigInteger('escalation_level_3_user_id')->unsigned()->nullable()->comment('Người nhận cấp 3|select[id,full_name]');
      $table->foreign('escalation_level_3_user_id')->references('id')->on('acl_users')->onDelete('set null');

      // Notifications
      $table->boolean('send_warning_notifications')->nullable()->default(true)->comment('Gửi cảnh báo|' . ControlTypeEnum::CHECKBOX->value);
      $table->integer('warning_before_breach')->nullable()->default(30)->comment('Cảnh báo trước khi vi phạm (phút)|' . ControlTypeEnum::NUMBER->value);

      // Auto-actions
      $table->boolean('auto_close_resolved_tickets')->nullable()->default(false)->comment('Tự động đóng ticket đã giải quyết|' . ControlTypeEnum::CHECKBOX->value);
      $table->integer('auto_close_after_hours')->nullable()->default(24)->comment('Tự động đóng sau (giờ)|' . ControlTypeEnum::NUMBER->value);

      // Penalties
      $table->boolean('track_violations')->nullable()->default(true)->comment('Theo dõi vi phạm|' . ControlTypeEnum::CHECKBOX->value);
      $table->json('violation_actions')->nullable()->comment('Hành động khi vi phạm');

      // Reporting
      $table->boolean('include_in_reports')->nullable()->default(true)->comment('Bao gồm trong báo cáo|' . ControlTypeEnum::CHECKBOX->value);

      // Meta
      $table->json('custom_settings')->nullable()->comment('Cài đặt tùy chỉnh');
      $table->text('notes')->nullable()->comment('Ghi chú|' . ControlTypeEnum::TEXTAREA->value);

      // Effective dates
      $table->timestamp('effective_from')->nullable()->comment('Hiệu lực từ|datetime');
      $table->timestamp('effective_to')->nullable()->comment('Hiệu lực đến|datetime');

      // Log columns
      $this->addLogColumns($table);

      // Indexes
      $table->index('status');
      $table->index('is_default');
      $table->index('priority_order');
    });

    $this->AddTableComment('Chính sách SLA cho Ticket');
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists($this->table);
  }
};
