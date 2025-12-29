<?php

use Modules\Core\Database\Migrations\Base\BaseMigration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Core\Enums\ControlTypeEnum;

return new class extends BaseMigration
{
  protected $table = 'crm_ticket_attachments';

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

      // Conversation reference (optional - if attached to a specific message)
      $table->bigInteger('conversation_id')->unsigned()->nullable()->comment('Cuộc hội thoại|select[id,id]');
      $table->foreign('conversation_id')->references('id')->on('crm_ticket_conversations')->onDelete('cascade');

      // File info
      $table->string('file_name', 255)->comment('Tên file|' . ControlTypeEnum::TEXT->value);
      $table->string('file_original_name', 255)->comment('Tên gốc|' . ControlTypeEnum::TEXT->value);
      $table->string('file_path', 500)->comment('Đường dẫn|' . ControlTypeEnum::TEXT->value);
      $table->string('file_url', 1000)->nullable()->comment('URL|' . ControlTypeEnum::TEXT->value);
      $table->string('file_type', 100)->comment('Loại file|' . ControlTypeEnum::TEXT->value);
      $table->string('mime_type', 100)->comment('Mime type|' . ControlTypeEnum::TEXT->value);
      $table->bigInteger('file_size')->unsigned()->comment('Kích thước (bytes)|' . ControlTypeEnum::NUMBER->value);

      // Classification
      $table->string('attachment_type', 50)->default('DOCUMENT')->comment('Loại đính kèm|' . ControlTypeEnum::ENUM->value . '#DOCUMENT: Tài liệu, #IMAGE: Hình ảnh, #VIDEO: Video, #AUDIO: Audio, #OTHER: Khác');

      // Image specific
      $table->integer('image_width')->nullable()->comment('Chiều rộng ảnh|' . ControlTypeEnum::NUMBER->value);
      $table->integer('image_height')->nullable()->comment('Chiều cao ảnh|' . ControlTypeEnum::NUMBER->value);
      $table->string('thumbnail_url', 1000)->nullable()->comment('URL thumbnail|' . ControlTypeEnum::TEXT->value);

      // Upload info
      $table->bigInteger('uploaded_by')->unsigned()->nullable()->comment('Người tải lên|select[id,full_name]');
      $table->foreign('uploaded_by')->references('id')->on('acl_users')->onDelete('set null');

      // Security
      $table->boolean('is_public')->nullable()->default(false)->comment('Công khai|' . ControlTypeEnum::CHECKBOX->value);
      $table->string('access_token', 100)->nullable()->comment('Token truy cập|' . ControlTypeEnum::TEXT->value);

      // Virus scan
      $table->boolean('is_scanned')->nullable()->default(false)->comment('Đã quét virus|' . ControlTypeEnum::CHECKBOX->value);
      $table->boolean('is_safe')->nullable()->default(true)->comment('An toàn|' . ControlTypeEnum::CHECKBOX->value);
      $table->string('scan_result', 255)->nullable()->comment('Kết quả quét|' . ControlTypeEnum::TEXT->value);

      // Meta
      $table->text('description')->nullable()->comment('Mô tả|' . ControlTypeEnum::TEXTAREA->value);
      $table->json('metadata')->nullable()->comment('Metadata');

      // Log columns
      $this->addLogColumns($table);

      // Indexes
      $table->index('ticket_id');
      $table->index('conversation_id');
      $table->index('uploaded_by');
      $table->index('file_type');
    });

    $this->AddTableComment('File đính kèm Ticket');
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists($this->table);
  }
};
