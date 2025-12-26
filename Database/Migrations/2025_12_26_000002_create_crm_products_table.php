<?php

use Modules\Core\Database\Migrations\Base\BaseMigration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Core\Enums\ControlTypeEnum;

return new class extends BaseMigration
{
  protected $table = 'crm_products';

  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create($this->table, function (Blueprint $table) {
      // Primary key
      $table->bigIncrements('id')->comment('ID|' . ControlTypeEnum::NUMBER->value);

      // Basic info
      $table->string('product_code', 50)->unique()->comment('Mã sản phẩm|' . ControlTypeEnum::TEXT->value);
      $table->string('product_name', 255)->comment('Tên sản phẩm|' . ControlTypeEnum::TEXT->value);
      $table->text('product_description')->nullable()->comment('Mô tả|' . ControlTypeEnum::TEXTAREA->value);
      $table->string('product_type', 50)->comment('Loại sản phẩm|' . ControlTypeEnum::ENUM->value . '#PRODUCT: Sản phẩm, #SERVICE: Dịch vụ, #SUBSCRIPTION: Gói cước, #LICENSE: Giấy phép, #SUPPORT: Hỗ trợ, #CONSULTING: Tư vấn');
      $table->string('product_status', 50)->default('ACTIVE')->comment('Trạng thái|' . ControlTypeEnum::ENUM->value . '#ACTIVE: Hoạt động, #INACTIVE: Không hoạt động, #DISCONTINUED: Dừng kinh doanh');
      $table->string('sku', 100)->nullable()->comment('SKU|' . ControlTypeEnum::TEXT->value);
      $table->string('barcode', 100)->nullable()->comment('Mã vạch|' . ControlTypeEnum::TEXT->value);
      $table->string('unit', 50)->nullable()->comment('Đơn vị tính|' . ControlTypeEnum::TEXT->value);

      // Pricing
      $table->decimal('base_price', 20, 2)->comment('Giá cơ bản|' . ControlTypeEnum::NUMBER->value);
      $table->decimal('cost_price', 20, 2)->nullable()->comment('Giá vốn|' . ControlTypeEnum::NUMBER->value);
      $table->decimal('min_price', 20, 2)->nullable()->comment('Giá tối thiểu|' . ControlTypeEnum::NUMBER->value);
      $table->decimal('max_discount_percent', 5, 2)->nullable()->comment('% giảm tối đa|' . ControlTypeEnum::NUMBER->value);
      $table->decimal('tax_rate', 5, 2)->nullable()->comment('% thuế VAT|' . ControlTypeEnum::NUMBER->value);
      $table->string('currency', 10)->default('VND')->comment('Tiền tệ|' . ControlTypeEnum::TEXT->value);
      $table->boolean('is_taxable')->nullable()->default(true)->comment('Tính thuế|' . ControlTypeEnum::CHECKBOX->value);

      // Inventory
      $table->integer('quantity_in_stock')->nullable()->default(0)->comment('Tồn kho|' . ControlTypeEnum::NUMBER->value);
      $table->integer('min_order_quantity')->nullable()->comment('Số lượng tối thiểu|' . ControlTypeEnum::NUMBER->value);
      $table->integer('max_order_quantity')->nullable()->comment('Số lượng tối đa|' . ControlTypeEnum::NUMBER->value);

      // Additional info
      $table->text('features')->nullable()->comment('Tính năng|' . ControlTypeEnum::TEXTAREA->value);
      $table->text('specifications')->nullable()->comment('Thông số kỹ thuật|' . ControlTypeEnum::TEXTAREA->value);
      $table->string('product_image', 500)->nullable()->comment('Hình ảnh|' . ControlTypeEnum::IMAGE->value);
      $table->integer('usage_count')->nullable()->default(0)->comment('Số lần dùng|' . ControlTypeEnum::NUMBER->value);
      $table->text('tags')->nullable()->comment('Tags|' . ControlTypeEnum::TEXT->value);

      // Foreign keys
      $table->bigInteger('category_id')->unsigned()->comment('Danh mục|select[id,category_name]');
      $table->foreign('category_id')->references('id')->on('crm_product_categories');

      // Log columns
      $this->addLogColumns($table);
    });

    $this->AddTableComment('Sản phẩm/Dịch vụ CRM');
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists($this->table);
  }
};
