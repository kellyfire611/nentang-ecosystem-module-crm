<?php

use Modules\Core\Database\Migrations\Base\BaseMigration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Core\Enums\ControlTypeEnum;

return new class extends BaseMigration
{
  protected $table = 'crm_ticket_categories';

  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create($this->table, function (Blueprint $table) {
      // Primary key
      $table->bigIncrements('id')->comment('ID|' . ControlTypeEnum::NUMBER->value);

      // Basic info
      $table->string('category_code', 50)->unique()->comment('Mã danh mục|' . ControlTypeEnum::TEXT->value);
      $table->string('category_name', 255)->comment('Tên danh mục|' . ControlTypeEnum::TEXT->value);
      $table->string('category_slug', 255)->unique()->comment('Slug|' . ControlTypeEnum::TEXT->value);
      $table->text('description')->nullable()->comment('Mô tả|' . ControlTypeEnum::TEXTAREA->value);
      $table->string('icon', 100)->nullable()->comment('Icon|' . ControlTypeEnum::TEXT->value);
      $table->string('color', 50)->nullable()->comment('Màu sắc|' . ControlTypeEnum::COLOR->value);

      // Parent category
      $table->bigInteger('parent_id')->unsigned()->nullable()->comment('Danh mục cha');
      $table->foreign('parent_id')->references('id')->on($this->table)->onDelete('set null');

      // SLA default
      $table->integer('default_response_time')->nullable()->comment('Thời gian phản hồi mặc định (phút)|' . ControlTypeEnum::NUMBER->value);
      $table->integer('default_resolution_time')->nullable()->comment('Thời gian giải quyết mặc định (phút)|' . ControlTypeEnum::NUMBER->value);

      // Auto-assignment
      $table->bigInteger('default_assignee_id')->unsigned()->nullable()->comment('Người xử lý mặc định|select[id,full_name]');
      $table->foreign('default_assignee_id')->references('id')->on('acl_users')->onDelete('set null');

      // Status
      $table->string('status', 50)->default('ACTIVE')->comment('Trạng thái|' . ControlTypeEnum::ENUM->value . '#ACTIVE: Hoạt động, #INACTIVE: Không hoạt động');
      $table->integer('display_order')->nullable()->default(0)->comment('Thứ tự hiển thị|' . ControlTypeEnum::NUMBER->value);

      // Knowledge base suggestion
      $table->boolean('enable_kb_suggestion')->nullable()->default(true)->comment('Cho phép gợi ý KB|' . ControlTypeEnum::CHECKBOX->value);

      // Log columns
      $this->addLogColumns($table);
    });

    $this->AddTableComment('Danh mục Ticket hỗ trợ');
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists($this->table);
  }
};
