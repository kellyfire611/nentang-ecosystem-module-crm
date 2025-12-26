<?php

use Modules\Core\Database\Migrations\Base\BaseMigration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Core\Enums\ControlTypeEnum;

return new class extends BaseMigration
{
  protected $table = 'crm_leads';

  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create($this->table, function (Blueprint $table) {
      // Primary key
      $table->bigIncrements('id')->comment('ID|' . ControlTypeEnum::NUMBER->value);

      // Basic info
      $table->string('lead_code', 50)->nullable()->comment('Mã lead|' . ControlTypeEnum::TEXT->value);
      $table->string('salutation', 20)->nullable()->comment('Xưng hô|' . ControlTypeEnum::TEXT->value);
      $table->string('first_name', 100)->nullable()->comment('Tên|' . ControlTypeEnum::TEXT->value);
      $table->string('last_name', 100)->nullable()->comment('Họ|' . ControlTypeEnum::TEXT->value);
      $table->string('full_name', 255)->comment('Tên đầy đủ|' . ControlTypeEnum::TEXT->value);
      $table->string('job_title', 100)->nullable()->comment('Chức danh|' . ControlTypeEnum::TEXT->value);
      $table->string('company_name', 255)->nullable()->comment('Tên công ty|' . ControlTypeEnum::TEXT->value);
      $table->string('industry', 100)->nullable()->comment('Ngành nghề|' . ControlTypeEnum::TEXT->value);
      $table->string('company_size', 50)->nullable()->comment('Quy mô công ty|' . ControlTypeEnum::ENUM->value . '#SMALL: Nhỏ, #MEDIUM: Vừa, #LARGE: Lớn, #ENTERPRISE: Doanh nghiệp');
      $table->string('website', 255)->nullable()->comment('Website|' . ControlTypeEnum::TEXT->value);

      // Contact info
      $table->string('email', 255)->nullable()->comment('Email|' . ControlTypeEnum::TEXT->value);
      $table->string('phone', 50)->nullable()->comment('Điện thoại|' . ControlTypeEnum::TEXT->value);
      $table->string('mobile', 50)->nullable()->comment('Điện thoại di động|' . ControlTypeEnum::TEXT->value);

      // Address
      $table->text('address')->nullable()->comment('Địa chỉ|' . ControlTypeEnum::TEXT->value);
      $table->string('city', 100)->nullable()->comment('Thành phố|' . ControlTypeEnum::TEXT->value);
      $table->string('district', 100)->nullable()->comment('Quận/Huyện|' . ControlTypeEnum::TEXT->value);
      $table->string('country', 100)->nullable()->comment('Quốc gia|' . ControlTypeEnum::TEXT->value);

      // Lead qualification
      $table->string('lead_source', 100)->comment('Nguồn lead|' . ControlTypeEnum::ENUM->value . '#WEBSITE: Website, #FACEBOOK: Facebook, #GOOGLE_ADS: Google Ads, #REFERRAL: Giới thiệu, #COLD_CALL: Gọi lạnh, #EVENT: Sự kiện, #OTHER: Khác');
      $table->string('lead_status', 50)->default('NEW')->comment('Trạng thái|' . ControlTypeEnum::ENUM->value . '#NEW: Mới, #CONTACTED: Đã liên hệ, #QUALIFIED: Đủ điều kiện, #UNQUALIFIED: Không đủ, #CONVERTED: Chuyển đổi, #LOST: Mất');
      $table->string('lead_rating', 20)->nullable()->default('WARM')->comment('Đánh giá|' . ControlTypeEnum::ENUM->value . '#HOT: Nóng, #WARM: Ấm, #COLD: Lạnh');
      $table->integer('lead_score')->nullable()->comment('Điểm lead|' . ControlTypeEnum::NUMBER->value);
      $table->string('interest_level', 50)->nullable()->comment('Mức quan tâm|' . ControlTypeEnum::ENUM->value . '#HIGH: Cao, #MEDIUM: Trung bình, #LOW: Thấp');

      // Financial
      $table->string('budget_range', 100)->nullable()->comment('Khoảng ngân sách|' . ControlTypeEnum::TEXT->value);
      $table->decimal('estimated_value', 20, 2)->nullable()->comment('Giá trị ước tính|' . ControlTypeEnum::NUMBER->value);

      // Details
      $table->text('requirement')->nullable()->comment('Nhu cầu/Yêu cầu|' . ControlTypeEnum::TEXTAREA->value);
      $table->string('product_interest', 500)->nullable()->comment('Sản phẩm quan tâm|' . ControlTypeEnum::TEXT->value);

      // Campaign & Tracking
      $table->bigInteger('campaign_id')->unsigned()->nullable()->comment('Chiến dịch|' . ControlTypeEnum::NUMBER->value);
      $table->string('campaign_name', 255)->nullable()->comment('Tên chiến dịch|' . ControlTypeEnum::TEXT->value);
      $table->string('utm_source', 100)->nullable()->comment('UTM Source|' . ControlTypeEnum::TEXT->value);
      $table->string('utm_medium', 100)->nullable()->comment('UTM Medium|' . ControlTypeEnum::TEXT->value);
      $table->string('utm_campaign', 100)->nullable()->comment('UTM Campaign|' . ControlTypeEnum::TEXT->value);
      $table->string('landing_page', 500)->nullable()->comment('Landing page|' . ControlTypeEnum::TEXT->value);
      $table->string('referrer', 500)->nullable()->comment('Referrer|' . ControlTypeEnum::TEXT->value);

      // Follow-up
      $table->text('notes')->nullable()->comment('Ghi chú|' . ControlTypeEnum::TEXTAREA->value);
      $table->timestamp('last_activity_date')->nullable()->comment('Hoạt động gần nhất|datetime');
      $table->timestamp('next_follow_up_date')->nullable()->comment('Ngày follow-up tiếp theo|datetime');

      // Conversion
      $table->timestamp('converted_date')->nullable()->comment('Ngày chuyển đổi|datetime');
      $table->string('lost_reason', 500)->nullable()->comment('Lý do mất|' . ControlTypeEnum::TEXT->value);
      $table->timestamp('lost_date')->nullable()->comment('Ngày mất|datetime');

      // Foreign keys
      $table->bigInteger('converted_customer_id')->unsigned()->nullable()->comment('Khách hàng sau chuyển đổi|select[id,customer_name]');
      $table->foreign('converted_customer_id')->references('id')->on('crm_customers')->onDelete('set null');

      $table->bigInteger('assigned_to_id')->unsigned()->nullable()->comment('Giao cho|select[id,full_name]');
      $table->foreign('assigned_to_id')->references('id')->on('acl_users')->onDelete('set null');

      // Log columns
      $this->addLogColumns($table);
    });

    $this->AddTableComment('Lead CRM');
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists($this->table);
  }
};
