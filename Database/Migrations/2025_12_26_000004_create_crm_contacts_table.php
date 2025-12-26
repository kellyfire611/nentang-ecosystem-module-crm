<?php

use Modules\Core\Database\Migrations\Base\BaseMigration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Core\Enums\ControlTypeEnum;

return new class extends BaseMigration
{
  protected $table = 'crm_contacts';

  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create($this->table, function (Blueprint $table) {
      // Primary key
      $table->bigIncrements('id')->comment('ID|' . ControlTypeEnum::NUMBER->value);

      // Basic info
      $table->string('contact_code', 50)->nullable()->comment('Mã người liên hệ|' . ControlTypeEnum::TEXT->value);
      $table->string('salutation', 20)->nullable()->comment('Xưng hô|' . ControlTypeEnum::TEXT->value);
      $table->string('first_name', 100)->nullable()->comment('Tên|' . ControlTypeEnum::TEXT->value);
      $table->string('last_name', 100)->nullable()->comment('Họ|' . ControlTypeEnum::TEXT->value);
      $table->string('full_name', 255)->comment('Tên đầy đủ|' . ControlTypeEnum::TEXT->value);
      $table->string('job_title', 100)->nullable()->comment('Chức danh|' . ControlTypeEnum::TEXT->value);
      $table->string('department', 100)->nullable()->comment('Phòng ban|' . ControlTypeEnum::TEXT->value);

      // Contact info
      $table->string('email', 255)->nullable()->comment('Email|' . ControlTypeEnum::TEXT->value);
      $table->string('phone', 50)->nullable()->comment('Điện thoại|' . ControlTypeEnum::TEXT->value);
      $table->string('mobile', 50)->nullable()->comment('Điện thoại di động|' . ControlTypeEnum::TEXT->value);
      $table->string('fax', 50)->nullable()->comment('Fax|' . ControlTypeEnum::TEXT->value);

      // Address
      $table->text('address')->nullable()->comment('Địa chỉ|' . ControlTypeEnum::TEXT->value);
      $table->string('city', 100)->nullable()->comment('Thành phố|' . ControlTypeEnum::TEXT->value);
      $table->string('district', 100)->nullable()->comment('Quận/Huyện|' . ControlTypeEnum::TEXT->value);
      $table->string('country', 100)->nullable()->comment('Quốc gia|' . ControlTypeEnum::TEXT->value);

      // Personal info
      $table->string('gender', 20)->nullable()->comment('Giới tính|' . ControlTypeEnum::ENUM->value . '#MALE: Nam, #FEMALE: Nữ, #OTHER: Khác');
      $table->date('date_of_birth')->nullable()->comment('Ngày sinh|date');
      $table->string('avatar', 500)->nullable()->comment('Avatar|' . ControlTypeEnum::IMAGE->value);

      // Relationship
      $table->boolean('is_primary')->default(false)->comment('Người liên hệ chính|' . ControlTypeEnum::CHECKBOX->value);
      $table->boolean('is_decision_maker')->default(false)->comment('Người ra quyết định|' . ControlTypeEnum::CHECKBOX->value);
      $table->string('contact_status', 50)->default('ACTIVE')->comment('Trạng thái|' . ControlTypeEnum::ENUM->value . '#ACTIVE: Hoạt động, #INACTIVE: Không hoạt động, #UNSUBSCRIBED: Hủy đăng ký');
      $table->string('preferred_contact_method', 50)->nullable()->comment('Phương thức liên hệ ưa thích|' . ControlTypeEnum::ENUM->value . '#EMAIL: Email, #PHONE: Điện thoại, #SMS: SMS, #MEETING: Gặp mặt');
      $table->string('preferred_contact_time', 100)->nullable()->comment('Thời gian liên hệ ưa thích|' . ControlTypeEnum::TEXT->value);

      // Social
      $table->string('social_linkedin', 255)->nullable()->comment('LinkedIn|' . ControlTypeEnum::TEXT->value);
      $table->string('social_facebook', 255)->nullable()->comment('Facebook|' . ControlTypeEnum::TEXT->value);
      $table->string('social_zalo', 100)->nullable()->comment('Zalo|' . ControlTypeEnum::TEXT->value);

      // Meta
      $table->text('notes')->nullable()->comment('Ghi chú|' . ControlTypeEnum::TEXTAREA->value);
      $table->timestamp('last_contact_date')->nullable()->comment('Lần liên hệ gần nhất|datetime');

      // Foreign keys
      $table->bigInteger('customer_id')->unsigned()->comment('Khách hàng|select[id,customer_name]');
      $table->foreign('customer_id')->references('id')->on('crm_customers')->onDelete('cascade');

      // Log columns
      $this->addLogColumns($table);
    });

    $this->AddTableComment('Người liên hệ CRM');
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists($this->table);
  }
};
