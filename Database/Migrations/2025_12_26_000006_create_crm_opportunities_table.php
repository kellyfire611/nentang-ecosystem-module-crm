<?php

use Modules\Core\Database\Migrations\Base\BaseMigration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Core\Enums\ControlTypeEnum;

return new class extends BaseMigration
{
  protected $table = 'crm_opportunities';

  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create($this->table, function (Blueprint $table) {
      // Primary key
      $table->bigIncrements('id')->comment('ID|' . ControlTypeEnum::NUMBER->value);

      // Basic info
      $table->string('opportunity_code', 50)->nullable()->comment('Mã cơ hội|' . ControlTypeEnum::TEXT->value);
      $table->string('opportunity_name', 255)->comment('Tên cơ hội|' . ControlTypeEnum::TEXT->value);
      $table->text('opportunity_description')->nullable()->comment('Mô tả|' . ControlTypeEnum::TEXTAREA->value);
      $table->string('opportunity_type', 50)->nullable()->comment('Loại cơ hội|' . ControlTypeEnum::ENUM->value . '#NEW_BUSINESS: Kinh doanh mới, #EXISTING_BUSINESS: Kinh doanh hiện tại, #UPSELL: Bán thêm, #CROSS_SELL: Bán chéo, #RENEWAL: Gia hạn');
      $table->string('opportunity_stage', 50)->comment('Giai đoạn|' . ControlTypeEnum::ENUM->value . '#PROSPECTING: Khám phá, #QUALIFICATION: Xác nhận, #NEEDS_ANALYSIS: Phân tích nhu cầu, #PROPOSAL: Đề xuất, #NEGOTIATION: Đàm phán, #CLOSED_WON: Đóng thành công, #CLOSED_LOST: Đóng thất bại');
      $table->string('opportunity_status', 50)->default('OPEN')->comment('Trạng thái|' . ControlTypeEnum::ENUM->value . '#OPEN: Mở, #WON: Thành công, #LOST: Thất bại, #SUSPENDED: Tạm dừng');

      // Probability & Amount
      $table->integer('probability')->nullable()->comment('Xác suất (%)|' . ControlTypeEnum::NUMBER->value);
      $table->decimal('amount', 20, 2)->nullable()->comment('Giá trị cơ hội|' . ControlTypeEnum::NUMBER->value);
      $table->string('currency', 10)->nullable()->default('VND')->comment('Tiền tệ|' . ControlTypeEnum::TEXT->value);
      $table->decimal('expected_revenue', 20, 2)->nullable()->comment('Doanh thu kỳ vọng|' . ControlTypeEnum::NUMBER->value);

      // Dates
      $table->date('close_date')->nullable()->comment('Ngày dự kiến chốt|date');
      $table->date('actual_close_date')->nullable()->comment('Ngày chốt thực tế|date');

      // Source & Campaign
      $table->string('lead_source', 100)->nullable()->comment('Nguồn lead|' . ControlTypeEnum::SELECT->value);
      $table->bigInteger('campaign_id')->unsigned()->nullable()->comment('Chiến dịch|' . ControlTypeEnum::NUMBER->value);
      $table->string('campaign_name', 255)->nullable()->comment('Tên chiến dịch|' . ControlTypeEnum::TEXT->value);

      // Details
      $table->text('competitor')->nullable()->comment('Đối thủ cạnh tranh|' . ControlTypeEnum::TEXTAREA->value);
      $table->string('next_step', 500)->nullable()->comment('Bước tiếp theo|' . ControlTypeEnum::TEXT->value);
      $table->text('pain_points')->nullable()->comment('Vấn đề khách|' . ControlTypeEnum::TEXTAREA->value);
      $table->text('solution_proposed')->nullable()->comment('Giải pháp đề xuất|' . ControlTypeEnum::TEXTAREA->value);
      $table->string('decision_makers', 500)->nullable()->comment('Người ra quyết định|' . ControlTypeEnum::TEXT->value);

      // Confirmations
      $table->boolean('budget_confirmed')->nullable()->default(false)->comment('Xác nhận ngân sách|' . ControlTypeEnum::CHECKBOX->value);
      $table->boolean('authority_confirmed')->nullable()->default(false)->comment('Xác nhận thẩm quyền|' . ControlTypeEnum::CHECKBOX->value);
      $table->boolean('need_confirmed')->nullable()->default(false)->comment('Xác nhận nhu cầu|' . ControlTypeEnum::CHECKBOX->value);
      $table->boolean('timeline_confirmed')->nullable()->default(false)->comment('Xác nhận lịch trình|' . ControlTypeEnum::CHECKBOX->value);

      // Meta
      $table->text('notes')->nullable()->comment('Ghi chú|' . ControlTypeEnum::TEXTAREA->value);
      $table->string('tags', 500)->nullable()->comment('Tags|' . ControlTypeEnum::TEXT->value);

      // Foreign keys
      $table->bigInteger('customer_id')->unsigned()->nullable()->comment('Khách hàng|select[id,customer_name]');
      $table->foreign('customer_id')->references('id')->on('crm_customers')->onDelete('set null');

      $table->bigInteger('contact_id')->unsigned()->nullable()->comment('Người liên hệ|select[id,full_name]');
      $table->foreign('contact_id')->references('id')->on('crm_contacts')->onDelete('set null');

      $table->bigInteger('lead_id')->unsigned()->nullable()->comment('Lead|select[id,full_name]');
      $table->foreign('lead_id')->references('id')->on('crm_leads')->onDelete('set null');

      $table->bigInteger('assigned_to_id')->unsigned()->nullable()->comment('Giao cho|select[id,full_name]');
      $table->foreign('assigned_to_id')->references('id')->on('acl_users')->onDelete('set null');

      // Log columns
      $this->addLogColumns($table);
    });

    $this->AddTableComment('Cơ hội kinh doanh CRM');
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists($this->table);
  }
};
