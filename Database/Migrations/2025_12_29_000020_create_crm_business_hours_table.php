<?php

use Modules\Core\Database\Migrations\Base\BaseMigration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Core\Enums\ControlTypeEnum;

return new class extends BaseMigration
{
  protected $table = 'crm_business_hours';

  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create($this->table, function (Blueprint $table) {
      // Primary key
      $table->bigIncrements('id')->comment('ID|' . ControlTypeEnum::NUMBER->value);

      // Basic info
      $table->string('name', 255)->comment('Tên|' . ControlTypeEnum::TEXT->value);
      $table->text('description')->nullable()->comment('Mô tả|' . ControlTypeEnum::TEXTAREA->value);

      // Timezone
      $table->string('timezone', 100)->default('Asia/Ho_Chi_Minh')->comment('Múi giờ|' . ControlTypeEnum::TEXT->value);

      // Status
      $table->string('status', 50)->default('ACTIVE')->comment('Trạng thái|' . ControlTypeEnum::ENUM->value . '#ACTIVE: Hoạt động, #INACTIVE: Không hoạt động');
      $table->boolean('is_default')->nullable()->default(false)->comment('Mặc định|' . ControlTypeEnum::CHECKBOX->value);

      // Working days configuration
      $table->json('working_days')->comment('Ngày làm việc');
      // Example: {"monday": {"enabled": true, "start": "09:00", "end": "18:00", "breaks": [{"start": "12:00", "end": "13:00"}]}}

      // Holidays
      $table->json('holidays')->nullable()->comment('Ngày nghỉ lễ');
      // Example: [{"date": "2025-01-01", "name": "New Year"}, {"date": "2025-02-10", "name": "Tet Holiday"}]

      // Special working days (working on normally non-working days)
      $table->json('special_working_days')->nullable()->comment('Ngày làm việc đặc biệt');

      // 24/7 support
      $table->boolean('is_24_7')->nullable()->default(false)->comment('Hỗ trợ 24/7|' . ControlTypeEnum::CHECKBOX->value);

      // Log columns
      $this->addLogColumns($table);

      // Indexes
      $table->index('status');
      $table->index('is_default');
    });

    $this->AddTableComment('Giờ làm việc');
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists($this->table);
  }
};
