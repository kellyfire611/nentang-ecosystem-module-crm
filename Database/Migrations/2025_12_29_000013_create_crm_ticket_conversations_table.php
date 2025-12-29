<?php

use Modules\Core\Database\Migrations\Base\BaseMigration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Core\Enums\ControlTypeEnum;

return new class extends BaseMigration
{
  protected $table = 'crm_ticket_conversations';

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

      // Author info
      $table->bigInteger('user_id')->unsigned()->nullable()->comment('Người gửi|select[id,full_name]');
      $table->foreign('user_id')->references('id')->on('acl_users')->onDelete('set null');

      // Message content
      $table->text('message')->comment('Nội dung tin nhắn|' . ControlTypeEnum::TEXTAREA->value);
      $table->string('message_format', 20)->default('PLAIN')->comment('Định dạng|' . ControlTypeEnum::ENUM->value . '#PLAIN: Văn bản thuần, #HTML: HTML, #MARKDOWN: Markdown');

      // Type
      $table->string('type', 50)->default('PUBLIC_REPLY')->comment('Loại tin nhắn|' . ControlTypeEnum::ENUM->value . '#PUBLIC_REPLY: Phản hồi công khai, #INTERNAL_NOTE: Ghi chú nội bộ, #SYSTEM: Hệ thống');

      // Sender type
      $table->string('sender_type', 50)->comment('Loại người gửi|' . ControlTypeEnum::ENUM->value . '#CUSTOMER: Khách hàng, #AGENT: Nhân viên, #SYSTEM: Hệ thống');

      // Email tracking
      $table->string('email_message_id', 255)->nullable()->comment('ID Email|' . ControlTypeEnum::TEXT->value);
      $table->boolean('sent_via_email')->nullable()->default(false)->comment('Gửi qua email|' . ControlTypeEnum::CHECKBOX->value);
      $table->timestamp('email_sent_at')->nullable()->comment('Thời gian gửi email|datetime');

      // Attachments
      $table->boolean('has_attachments')->nullable()->default(false)->comment('Có đính kèm|' . ControlTypeEnum::CHECKBOX->value);
      $table->integer('attachment_count')->nullable()->default(0)->comment('Số file đính kèm|' . ControlTypeEnum::NUMBER->value);

      // Status tracking
      $table->boolean('is_read')->nullable()->default(false)->comment('Đã đọc|' . ControlTypeEnum::CHECKBOX->value);
      $table->timestamp('read_at')->nullable()->comment('Thời gian đọc|datetime');

      // Canned response
      $table->bigInteger('canned_response_id')->unsigned()->nullable()->comment('Mẫu câu trả lời|select[id,title]');
      // $table->foreign('canned_response_id')->references('id')->on('crm_canned_responses')->onDelete('set null');

      // Meta
      $table->json('metadata')->nullable()->comment('Metadata');

      // Log columns
      $this->addLogColumns($table);

      // Indexes
      $table->index('ticket_id');
      $table->index(['ticket_id', 'type']);
      $table->index('user_id');
      $table->index('created_at');
    });

    $this->AddTableComment('Cuộc hội thoại Ticket');
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists($this->table);
  }
};
