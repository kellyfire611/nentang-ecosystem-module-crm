<?php

use Modules\Core\Database\Migrations\Base\BaseMigration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Core\Enums\ControlTypeEnum;

return new class extends BaseMigration
{
  protected $table = 'crm_ticket_history';

  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create($this->table, function (Blueprint $table) {
      // Primary key
      $table->bigIncrements('id')->comment('ID|' . ControlTypeEnum::NUMBER->value);

      // Ticket reference
      $table->bigInteger('ticket_id')->unsigned()->comment('Ticket|select[id,ticket_code]');
      $table->foreign('ticket_id')->references('id')->on('crm_tickets')->onDelete('cascade');

      // Actor info
      $table->bigInteger('actor_id')->unsigned()->nullable()->comment('Người thực hiện|select[id,full_name]');
      $table->foreign('actor_id')->references('id')->on('acl_users')->onDelete('set null');

      $table->string('actor_type', 50)->default('USER')->comment('Loại tác nhân|' . ControlTypeEnum::ENUM->value . '#USER: Người dùng, #SYSTEM: Hệ thống, #AUTOMATION: Tự động');
      $table->string('actor_name', 255)->nullable()->comment('Tên tác nhân|' . ControlTypeEnum::TEXT->value);

      // Action info
      $table->string('action', 100)->comment('Hành động|' . ControlTypeEnum::TEXT->value);
      $table->string('action_type', 50)->comment('Loại hành động|' . ControlTypeEnum::ENUM->value . '#CREATE: Tạo mới, #UPDATE: Cập nhật, #DELETE: Xóa, #STATUS_CHANGE: Thay đổi trạng thái, #ASSIGN: Gán việc, #COMMENT: Bình luận, #ATTACHMENT: Đính kèm, #REOPEN: Mở lại, #CLOSE: Đóng, #RESOLVE: Giải quyết, #ESCALATE: Leo thang, #MERGE: Gộp, #SPLIT: Tách');

      // Field changes
      $table->string('field_name', 100)->nullable()->comment('Tên trường|' . ControlTypeEnum::TEXT->value);
      $table->text('old_value')->nullable()->comment('Giá trị cũ|' . ControlTypeEnum::TEXTAREA->value);
      $table->text('new_value')->nullable()->comment('Giá trị mới|' . ControlTypeEnum::TEXTAREA->value);

      // Description
      $table->text('description')->nullable()->comment('Mô tả|' . ControlTypeEnum::TEXTAREA->value);

      // IP & User Agent
      $table->string('ip_address', 50)->nullable()->comment('Địa chỉ IP|' . ControlTypeEnum::TEXT->value);
      $table->string('user_agent', 500)->nullable()->comment('User Agent|' . ControlTypeEnum::TEXT->value);

      // Meta
      $table->json('metadata')->nullable()->comment('Metadata');

      // Event type (for filtering)
      $table->string('event_category', 50)->nullable()->comment('Danh mục sự kiện|' . ControlTypeEnum::ENUM->value . '#TICKET: Ticket, #CONVERSATION: Hội thoại, #ASSIGNMENT: Phân công, #SLA: SLA, #REVIEW: Đánh giá, #OTHER: Khác');

      // Is visible to customer
      $table->boolean('is_visible_to_customer')->nullable()->default(true)->comment('Hiển thị cho khách|' . ControlTypeEnum::CHECKBOX->value);

      // Timestamp
      $table->timestamp('created_at')->nullable()->comment('Thời gian tạo|datetime');
      $table->bigInteger('created_by')->unsigned()->nullable()->comment('Người tạo|select[id,full_name]');

      // Indexes
      $table->index('ticket_id');
      $table->index('actor_id');
      $table->index('action_type');
      $table->index('event_category');
      $table->index('created_at');
    });

    $this->AddTableComment('Lịch sử thay đổi Ticket (Audit Log)');
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists($this->table);
  }
};
