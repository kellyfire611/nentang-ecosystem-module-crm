<?php

use Modules\Core\Database\Migrations\Base\BaseMigration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Core\Enums\ControlTypeEnum;

return new class extends BaseMigration
{
  protected $table = 'crm_ticket_tags';

  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create($this->table, function (Blueprint $table) {
      // Primary key
      $table->bigIncrements('id')->comment('ID|' . ControlTypeEnum::NUMBER->value);

      // Basic info
      $table->string('tag_name', 100)->unique()->comment('Tên tag|' . ControlTypeEnum::TEXT->value);
      $table->string('tag_slug', 100)->unique()->comment('Slug|' . ControlTypeEnum::TEXT->value);
      $table->text('description')->nullable()->comment('Mô tả|' . ControlTypeEnum::TEXTAREA->value);

      // Styling
      $table->string('color', 50)->nullable()->default('#3b82f6')->comment('Màu sắc|' . ControlTypeEnum::COLOR->value);
      $table->string('icon', 100)->nullable()->comment('Icon|' . ControlTypeEnum::TEXT->value);

      // Category
      $table->string('tag_category', 100)->nullable()->comment('Danh mục tag|' . ControlTypeEnum::TEXT->value);

      // Usage tracking
      $table->integer('usage_count')->nullable()->default(0)->comment('Số lần sử dụng|' . ControlTypeEnum::NUMBER->value);
      $table->timestamp('last_used_at')->nullable()->comment('Lần dùng cuối|datetime');

      // Status
      $table->string('status', 50)->default('ACTIVE')->comment('Trạng thái|' . ControlTypeEnum::ENUM->value . '#ACTIVE: Hoạt động, #INACTIVE: Không hoạt động');
      $table->integer('display_order')->nullable()->default(0)->comment('Thứ tự hiển thị|' . ControlTypeEnum::NUMBER->value);

      // Auto-tagging
      $table->boolean('auto_apply')->nullable()->default(false)->comment('Tự động áp dụng|' . ControlTypeEnum::CHECKBOX->value);
      $table->json('auto_apply_rules')->nullable()->comment('Quy tắc tự động');

      // Log columns
      $this->addLogColumns($table);

      // Indexes
      $table->index('tag_slug');
      $table->index('status');
      $table->index('usage_count');
    });

    $this->AddTableComment('Tag cho Ticket');
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists($this->table);
  }
};
