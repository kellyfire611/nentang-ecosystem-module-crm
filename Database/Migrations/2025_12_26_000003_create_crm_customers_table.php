<?php

use Modules\Core\Database\Migrations\Base\BaseMigration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Core\Enums\ControlTypeEnum;

return new class extends BaseMigration
{
  protected $table = 'crm_customers';

  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create($this->table, function (Blueprint $table) {
      // Primary key
      $table->bigIncrements('id')->comment('ID|' . ControlTypeEnum::NUMBER->value);

      // Basic info
      $table->string('customer_code', 50)->unique()->comment('Mã khách hàng|' . ControlTypeEnum::TEXT->value);
      $table->string('customer_name', 255)->comment('Tên khách hàng|' . ControlTypeEnum::TEXT->value);
      $table->string('customer_type', 50)->comment('Loại khách hàng|' . ControlTypeEnum::ENUM->value . '#INDIVIDUAL: Cá nhân, #COMPANY: Công ty');
      $table->string('customer_status', 50)->default('ACTIVE')->comment('Trạng thái|' . ControlTypeEnum::ENUM->value . '#ACTIVE: Hoạt động, #INACTIVE: Không hoạt động, #SUSPENDED: Tạm ngừng, #BLACKLIST: Danh sách đen');
      $table->string('customer_level', 50)->nullable()->default('STANDARD')->comment('Cấp độ|' . ControlTypeEnum::ENUM->value . '#STANDARD: Tiêu chuẩn, #SILVER: Bạc, #GOLD: Vàng, #PLATINUM: Platinum, #VIP: VIP');
      $table->string('customer_source', 100)->nullable()->comment('Nguồn|' . ControlTypeEnum::ENUM->value . '#WEBSITE: Website, #REFERRAL: Giới thiệu, #ADVERTISEMENT: Quảng cáo, #COLD_CALL: Gọi lạnh, #EVENT: Sự kiện, #SOCIAL_MEDIA: Mạng xã hội');
      $table->string('tax_code', 50)->nullable()->comment('Mã số thuế|' . ControlTypeEnum::TEXT->value);
      $table->string('company_name', 255)->nullable()->comment('Tên công ty|' . ControlTypeEnum::TEXT->value);
      $table->string('industry', 100)->nullable()->comment('Ngành nghề|' . ControlTypeEnum::TEXT->value);
      $table->string('company_size', 50)->nullable()->comment('Quy mô công ty|' . ControlTypeEnum::ENUM->value . '#SMALL: Nhỏ, #MEDIUM: Vừa, #LARGE: Lớn, #ENTERPRISE: Doanh nghiệp');

      // Contact info
      $table->string('website', 255)->nullable()->comment('Website|' . ControlTypeEnum::TEXT->value);
      $table->string('email', 255)->nullable()->comment('Email|' . ControlTypeEnum::TEXT->value);
      $table->string('phone', 50)->nullable()->comment('Điện thoại|' . ControlTypeEnum::TEXT->value);
      $table->string('fax', 50)->nullable()->comment('Fax|' . ControlTypeEnum::TEXT->value);

      // Address
      $table->text('address')->nullable()->comment('Địa chỉ|' . ControlTypeEnum::TEXT->value);
      $table->string('city', 100)->nullable()->comment('Thành phố|' . ControlTypeEnum::TEXT->value);
      $table->string('district', 100)->nullable()->comment('Quận/Huyện|' . ControlTypeEnum::TEXT->value);
      $table->string('ward', 100)->nullable()->comment('Phường/Xã|' . ControlTypeEnum::TEXT->value);
      $table->string('country', 100)->nullable()->comment('Quốc gia|' . ControlTypeEnum::TEXT->value);
      $table->string('postal_code', 20)->nullable()->comment('Mã bưu điện|' . ControlTypeEnum::TEXT->value);
      $table->text('billing_address')->nullable()->comment('Địa chỉ thanh toán|' . ControlTypeEnum::TEXT->value);
      $table->text('shipping_address')->nullable()->comment('Địa chỉ giao hàng|' . ControlTypeEnum::TEXT->value);

      // Additional info
      $table->text('description')->nullable()->comment('Mô tả|' . ControlTypeEnum::TEXTAREA->value);
      $table->string('avatar', 500)->nullable()->comment('Avatar|' . ControlTypeEnum::IMAGE->value);

      // Financial info
      $table->decimal('annual_revenue', 20, 2)->nullable()->comment('Doanh thu hàng năm|' . ControlTypeEnum::NUMBER->value);
      $table->decimal('total_revenue', 20, 2)->nullable()->comment('Tổng doanh thu|' . ControlTypeEnum::NUMBER->value);
      $table->integer('total_orders')->nullable()->default(0)->comment('Tổng đơn hàng|' . ControlTypeEnum::NUMBER->value);
      $table->decimal('credit_limit', 20, 2)->nullable()->comment('Hạn mức tín dụng|' . ControlTypeEnum::NUMBER->value);
      $table->decimal('outstanding_amount', 20, 2)->nullable()->default(0)->comment('Số tiền nợ|' . ControlTypeEnum::NUMBER->value);

      // Dates
      $table->timestamp('last_contact_date')->nullable()->comment('Lần liên hệ gần nhất|datetime');
      $table->timestamp('last_order_date')->nullable()->comment('Lần đặt hàng gần nhất|datetime');

      // Meta
      $table->text('notes')->nullable()->comment('Ghi chú|' . ControlTypeEnum::TEXTAREA->value);
      $table->string('tags', 500)->nullable()->comment('Tags|' . ControlTypeEnum::TEXT->value);
      $table->json('custom_fields')->nullable()->comment('Trường tùy chỉnh');

      // Foreign keys
      $table->bigInteger('assigned_to_id')->unsigned()->nullable()->comment('Giao cho|select[id,full_name]');
      $table->foreign('assigned_to_id')->references('id')->on('acl_users')->onDelete('set null');

      // Log columns
      $this->addLogColumns($table);
    });

    $this->AddTableComment('Khách hàng CRM');
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists($this->table);
  }
};
