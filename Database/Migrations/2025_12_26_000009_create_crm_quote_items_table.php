<?php

use Modules\Core\Database\Migrations\Base\BaseMigration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Core\Enums\ControlTypeEnum;

return new class extends BaseMigration
{
  protected $table = 'crm_quote_items';

  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create($this->table, function (Blueprint $table) {
      // Primary key
      $table->bigIncrements('id')->comment('ID|' . ControlTypeEnum::NUMBER->value);

      // Basic info
      $table->string('item_type', 50)->comment('Loại chi tiết|' . ControlTypeEnum::ENUM->value . '#PRODUCT: Sản phẩm, #SERVICE: Dịch vụ, #CUSTOM: Tùy chỉnh, #USECASE_GROUP: Nhóm usecase, #USECASE: Usecase, #TRANSACTION: Giao dịch, #SECTION_HEADER: Tiêu đề, #NOTE: Ghi chú');
      $table->string('item_code', 50)->nullable()->comment('Mã chi tiết|' . ControlTypeEnum::TEXT->value);
      $table->string('item_name', 500)->comment('Tên chi tiết|' . ControlTypeEnum::TEXT->value);
      $table->text('item_description')->nullable()->comment('Mô tả|' . ControlTypeEnum::TEXTAREA->value);
      $table->json('item_specifications')->nullable()->comment('Thông số kỹ thuật');

      // Quantity
      $table->decimal('quantity', 20, 4)->comment('Số lượng|' . ControlTypeEnum::NUMBER->value);
      $table->string('unit', 50)->nullable()->comment('Đơn vị|' . ControlTypeEnum::TEXT->value);
      $table->decimal('min_quantity', 20, 4)->nullable()->comment('SL tối thiểu|' . ControlTypeEnum::NUMBER->value);
      $table->decimal('max_quantity', 20, 4)->nullable()->comment('SL tối đa|' . ControlTypeEnum::NUMBER->value);

      // Pricing
      $table->decimal('unit_price', 20, 2)->comment('Đơn giá|' . ControlTypeEnum::NUMBER->value);
      $table->decimal('cost_price', 20, 2)->nullable()->comment('Giá vốn|' . ControlTypeEnum::NUMBER->value);
      $table->decimal('original_price', 20, 2)->nullable()->comment('Giá gốc|' . ControlTypeEnum::NUMBER->value);

      // Discount
      $table->string('discount_type', 20)->nullable()->comment('Loại giảm giá|' . ControlTypeEnum::ENUM->value . '#PERCENTAGE: Phần trăm, #FIXED_AMOUNT: Số tiền cố định');
      $table->decimal('discount_percent', 5, 2)->nullable()->comment('% giảm|' . ControlTypeEnum::NUMBER->value);
      $table->decimal('discount_amount', 20, 2)->nullable()->comment('Số tiền giảm|' . ControlTypeEnum::NUMBER->value);

      // Tax
      $table->boolean('is_taxable')->nullable()->default(true)->comment('Tính thuế|' . ControlTypeEnum::CHECKBOX->value);
      $table->decimal('tax_rate', 5, 2)->nullable()->comment('% thuế|' . ControlTypeEnum::NUMBER->value);
      $table->decimal('tax_amount', 20, 2)->nullable()->comment('Số tiền thuế|' . ControlTypeEnum::NUMBER->value);

      // Total
      $table->decimal('line_total', 20, 2)->nullable()->comment('Tổng dòng|' . ControlTypeEnum::NUMBER->value);

      // Details
      $table->integer('line_number')->nullable()->comment('Số thứ tự|' . ControlTypeEnum::NUMBER->value);
      $table->text('notes')->nullable()->comment('Ghi chú|' . ControlTypeEnum::TEXTAREA->value);
      $table->integer('sort_order')->nullable()->comment('Thứ tự|' . ControlTypeEnum::NUMBER->value);

      // Foreign keys
      $table->bigInteger('quote_id')->unsigned()->comment('Báo giá|select[id,quote_number]');
      $table->foreign('quote_id')->references('id')->on('crm_quotes')->onDelete('cascade');

      $table->bigInteger('product_id')->unsigned()->nullable()->comment('Sản phẩm|select[id,product_name]');
      $table->foreign('product_id')->references('id')->on('crm_products')->onDelete('set null');

      $table->bigInteger('parent_item_id')->unsigned()->nullable()->comment('Chi tiết cha');
      $table->foreign('parent_item_id')->references('id')->on($this->table)->onDelete('cascade');

      // Log columns
      $this->addLogColumns($table);
    });

    $this->AddTableComment('Chi tiết báo giá CRM');
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists($this->table);
  }
};
