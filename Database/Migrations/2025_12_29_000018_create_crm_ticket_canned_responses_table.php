<?php

use Modules\Core\Database\Migrations\Base\BaseMigration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Core\Enums\ControlTypeEnum;

return new class extends BaseMigration
{
  protected $table = 'crm_ticket_canned_responses';

  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create($this->table, function (Blueprint $table) {
      // Primary key
      $table->bigIncrements('id')->comment('ID|' . ControlTypeEnum::NUMBER->value);

      // Basic info
      $table->string('title', 255)->comment('Tiêu đề|' . ControlTypeEnum::TEXT->value);
      $table->string('shortcut', 50)->nullable()->unique()->comment('Phím tắt|' . ControlTypeEnum::TEXT->value);
      $table->text('content')->comment('Nội dung|' . ControlTypeEnum::TEXTAREA->value);
      $table->string('content_format', 20)->default('HTML')->comment('Định dạng|' . ControlTypeEnum::ENUM->value . '#PLAIN: Văn bản thuần, #HTML: HTML, #MARKDOWN: Markdown');

      // Category
      $table->bigInteger('category_id')->unsigned()->nullable()->comment('Danh mục|select[id,category_name]');
      $table->foreign('category_id')->references('id')->on('crm_ticket_categories')->onDelete('set null');

      // Scope
      $table->string('scope', 50)->default('GLOBAL')->comment('Phạm vi|' . ControlTypeEnum::ENUM->value . '#GLOBAL: Toàn cục, #TEAM: Nhóm, #PERSONAL: Cá nhân');
      
      // Team/User
      $table->bigInteger('team_id')->unsigned()->nullable()->comment('Nhóm|select[id,name]');
      // $table->foreign('team_id')->references('id')->on('crm_teams')->onDelete('cascade');

      $table->bigInteger('user_id')->unsigned()->nullable()->comment('Người dùng|select[id,full_name]');
      $table->foreign('user_id')->references('id')->on('acl_users')->onDelete('cascade');

      // Language
      $table->string('language', 10)->nullable()->default('vi')->comment('Ngôn ngữ|' . ControlTypeEnum::ENUM->value . '#vi: Tiếng Việt, #en: English');

      // Variables support
      $table->json('available_variables')->nullable()->comment('Biến khả dụng');
      $table->text('variables_description')->nullable()->comment('Mô tả biến|' . ControlTypeEnum::TEXTAREA->value);

      // Usage tracking
      $table->integer('usage_count')->nullable()->default(0)->comment('Số lần sử dụng|' . ControlTypeEnum::NUMBER->value);
      $table->timestamp('last_used_at')->nullable()->comment('Lần dùng cuối|datetime');

      // Status
      $table->string('status', 50)->default('ACTIVE')->comment('Trạng thái|' . ControlTypeEnum::ENUM->value . '#ACTIVE: Hoạt động, #INACTIVE: Không hoạt động, #DRAFT: Nháp');
      $table->boolean('is_favorite')->nullable()->default(false)->comment('Yêu thích|' . ControlTypeEnum::CHECKBOX->value);
      $table->integer('display_order')->nullable()->default(0)->comment('Thứ tự hiển thị|' . ControlTypeEnum::NUMBER->value);

      // Tags
      $table->string('tags', 500)->nullable()->comment('Tags|' . ControlTypeEnum::TEXT->value);

      // Attachments
      $table->boolean('has_attachments')->nullable()->default(false)->comment('Có đính kèm|' . ControlTypeEnum::CHECKBOX->value);
      $table->json('attachments')->nullable()->comment('File đính kèm');

      // Log columns
      $this->addLogColumns($table);

      // Indexes
      $table->index('shortcut');
      $table->index('category_id');
      $table->index('scope');
      $table->index(['user_id', 'status']);
    });

    $this->AddTableComment('Mẫu câu trả lời nhanh (Canned Responses)');
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists($this->table);
  }
};
