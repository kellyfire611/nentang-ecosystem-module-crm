<?php

use Modules\Core\Database\Migrations\Base\BaseMigration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Core\Enums\ControlTypeEnum;

return new class extends BaseMigration
{
  protected $table = 'crm_product_categories';

  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create($this->table, function (Blueprint $table) {
      // Primary key
      $table->bigIncrements('id')->comment('ID|' . ControlTypeEnum::NUMBER->value);

      // Properties
      $table->string('category_code', 50)->nullable()->comment('Mã danh mục|' . ControlTypeEnum::TEXT->value);
      $table->string('category_name', 255)->comment('Tên danh mục|' . ControlTypeEnum::TEXT->value);
      $table->text('category_description')->nullable()->comment('Mô tả|' . ControlTypeEnum::TEXTAREA->value);
      $table->string('category_status', 50)->default('ACTIVE')->comment('Trạng thái|' . ControlTypeEnum::ENUM->value . '#ACTIVE: Hoạt động, #INACTIVE: Không hoạt động');
      $table->string('category_image', 500)->nullable()->comment('Hình ảnh|' . ControlTypeEnum::IMAGE->value);
      $table->string('parent_path', 500)->nullable()->comment('Đường dẫn cha|' . ControlTypeEnum::TEXT->value);
      $table->integer('level')->nullable()->comment('Cấp độ|' . ControlTypeEnum::NUMBER->value);
      $table->integer('sort_order')->nullable()->comment('Thứ tự|' . ControlTypeEnum::NUMBER->value);
      $table->boolean('is_featured')->nullable()->default(false)->comment('Nổi bật|' . ControlTypeEnum::CHECKBOX->value);
      $table->integer('product_count')->nullable()->default(0)->comment('Số sản phẩm|' . ControlTypeEnum::NUMBER->value);
      $table->string('seo_title', 255)->nullable()->comment('Tiêu đề SEO|' . ControlTypeEnum::TEXT->value);
      $table->text('seo_description')->nullable()->comment('Mô tả SEO|' . ControlTypeEnum::TEXTAREA->value);

      // Foreign keys
      $table->bigInteger('parent_id')->unsigned()->nullable()->comment('Danh mục cha|select[id,category_name]');
      $table->foreign('parent_id')->references('id')->on($this->table)->onDelete('set null');

      // Log columns
      $this->addLogColumns($table);
    });

    $this->AddTableComment('Danh mục sản phẩm/dịch vụ CRM');
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists($this->table);
  }
};
