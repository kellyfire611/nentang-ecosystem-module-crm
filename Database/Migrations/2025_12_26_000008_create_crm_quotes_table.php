<?php

use Modules\Core\Database\Migrations\Base\BaseMigration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Core\Enums\ControlTypeEnum;

return new class extends BaseMigration
{
  protected $table = 'crm_quotes';

  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create($this->table, function (Blueprint $table) {
      // Primary key
      $table->bigIncrements('id')->comment('ID|' . ControlTypeEnum::NUMBER->value);

      // Basic info
      $table->string('quote_number', 50)->unique()->comment('Số báo giá|' . ControlTypeEnum::TEXT->value);
      $table->string('quote_title', 500)->comment('Tiêu đề|' . ControlTypeEnum::TEXT->value);
      $table->text('quote_description')->nullable()->comment('Mô tả|' . ControlTypeEnum::TEXTAREA->value);
      $table->string('quote_status', 50)->default('DRAFT')->comment('Trạng thái|' . ControlTypeEnum::ENUM->value . '#DRAFT: Nháp, #PENDING_APPROVAL: Chờ phê duyệt, #APPROVED: Đã phê duyệt, #SENT: Đã gửi, #VIEWED: Đã xem, #ACCEPTED: Chấp nhận, #REJECTED: Từ chối, #EXPIRED: Hết hạn, #CANCELLED: Hủy');
      $table->string('quote_type', 50)->nullable()->comment('Loại báo giá|' . ControlTypeEnum::ENUM->value . '#STANDARD: Chuẩn, #RENEWAL: Gia hạn, #UPSELL: Bán thêm, #DISCOUNT: Giảm giá, #CUSTOM: Tùy chỉnh');

      // Versioning
      $table->integer('revision')->default(1)->comment('Phiên bản|' . ControlTypeEnum::NUMBER->value);
      $table->boolean('is_latest_revision')->nullable()->default(true)->comment('Phiên bản mới nhất|' . ControlTypeEnum::CHECKBOX->value);
      $table->bigInteger('parent_quote_id')->unsigned()->nullable()->comment('Báo giá gốc');
      $table->foreign('parent_quote_id')->references('id')->on($this->table)->onDelete('set null');

      // Pricing
      $table->decimal('subtotal', 20, 2)->nullable()->comment('Tổng tiền trước|' . ControlTypeEnum::NUMBER->value);
      $table->string('discount_type', 20)->nullable()->comment('Loại giảm giá|' . ControlTypeEnum::ENUM->value . '#PERCENTAGE: Phần trăm, #FIXED_AMOUNT: Số tiền cố định');
      $table->decimal('discount_percent', 5, 2)->nullable()->comment('% giảm giá|' . ControlTypeEnum::NUMBER->value);
      $table->decimal('discount_amount', 20, 2)->nullable()->comment('Số tiền giảm|' . ControlTypeEnum::NUMBER->value);
      $table->string('discount_reason', 500)->nullable()->comment('Lý do giảm giá|' . ControlTypeEnum::TEXT->value);

      // Tax
      $table->string('tax_type', 20)->nullable()->comment('Loại thuế|' . ControlTypeEnum::ENUM->value . '#INCLUSIVE: Đã bao gồm, #EXCLUSIVE: Chưa bao gồm');
      $table->decimal('tax_rate', 5, 2)->nullable()->comment('% thuế|' . ControlTypeEnum::NUMBER->value);
      $table->decimal('tax_amount', 20, 2)->nullable()->comment('Số tiền thuế|' . ControlTypeEnum::NUMBER->value);
      $table->decimal('total_amount', 20, 2)->nullable()->comment('Tổng tiền|' . ControlTypeEnum::NUMBER->value);

      // Currency
      $table->string('currency', 10)->default('VND')->comment('Tiền tệ|' . ControlTypeEnum::TEXT->value);
      $table->decimal('exchange_rate', 20, 6)->nullable()->comment('Tỷ giá|' . ControlTypeEnum::NUMBER->value);

      // Dates
      $table->date('quote_date')->comment('Ngày lập|date');
      $table->date('valid_from')->nullable()->comment('Hiệu lực từ|date');
      $table->date('valid_until')->nullable()->comment('Hết hạn|date');
      $table->timestamp('sent_at')->nullable()->comment('Thời gian gửi|datetime');
      $table->timestamp('viewed_at')->nullable()->comment('Thời gian xem|datetime');
      $table->timestamp('responded_at')->nullable()->comment('Thời gian phản hồi|datetime');
      $table->timestamp('approved_at')->nullable()->comment('Thời gian phê duyệt|datetime');

      // Customer snapshot
      $table->string('customer_name', 255)->nullable()->comment('Tên khách hàng|' . ControlTypeEnum::TEXT->value);
      $table->string('customer_email', 255)->nullable()->comment('Email khách|' . ControlTypeEnum::TEXT->value);
      $table->string('customer_phone', 50)->nullable()->comment('Điện thoại khách|' . ControlTypeEnum::TEXT->value);
      $table->string('customer_company', 255)->nullable()->comment('Công ty khách|' . ControlTypeEnum::TEXT->value);
      $table->string('customer_tax_code', 50)->nullable()->comment('Mã số thuế|' . ControlTypeEnum::TEXT->value);
      $table->text('billing_address')->nullable()->comment('Địa chỉ thanh toán|' . ControlTypeEnum::TEXTAREA->value);
      $table->text('shipping_address')->nullable()->comment('Địa chỉ giao hàng|' . ControlTypeEnum::TEXTAREA->value);

      // Terms
      $table->text('payment_terms')->nullable()->comment('Điều khoản thanh toán|' . ControlTypeEnum::TEXTAREA->value);
      $table->text('delivery_terms')->nullable()->comment('Điều khoản giao hàng|' . ControlTypeEnum::TEXTAREA->value);
      $table->text('warranty_terms')->nullable()->comment('Điều khoản bảo hành|' . ControlTypeEnum::TEXTAREA->value);
      $table->text('additional_terms')->nullable()->comment('Điều khoản bổ sung|' . ControlTypeEnum::TEXTAREA->value);
      $table->text('internal_notes')->nullable()->comment('Ghi chú nội bộ|' . ControlTypeEnum::TEXTAREA->value);
      $table->text('customer_notes')->nullable()->comment('Ghi chú cho khách|' . ControlTypeEnum::TEXTAREA->value);

      // Public viewing
      $table->string('public_token', 100)->nullable()->comment('Token công khai|' . ControlTypeEnum::TEXT->value);
      $table->timestamp('public_token_expires_at')->nullable()->comment('Token hết hạn|datetime');
      $table->integer('view_count')->nullable()->default(0)->comment('Số lần xem|' . ControlTypeEnum::NUMBER->value);

      // Signature
      $table->boolean('require_signature')->nullable()->default(false)->comment('Yêu cầu ký|' . ControlTypeEnum::CHECKBOX->value);
      $table->text('customer_signature')->nullable()->comment('Chữ ký khách|' . ControlTypeEnum::TEXTAREA->value);
      $table->timestamp('signed_at')->nullable()->comment('Thời gian ký|datetime');

      // Response
      $table->text('accept_reject_reason')->nullable()->comment('Lý do chấp nhận/từ chối|' . ControlTypeEnum::TEXTAREA->value);
      $table->text('customer_feedback')->nullable()->comment('Phản hồi khách|' . ControlTypeEnum::TEXTAREA->value);
      $table->text('negotiation_notes')->nullable()->comment('Ghi chú đàm phán|' . ControlTypeEnum::TEXTAREA->value);

      // Approval
      $table->boolean('requires_approval')->nullable()->default(false)->comment('Cần phê duyệt|' . ControlTypeEnum::CHECKBOX->value);
      $table->string('approval_status', 50)->nullable()->comment('Trạng thái phê duyệt|' . ControlTypeEnum::ENUM->value . '#PENDING: Chờ, #APPROVED: Đã phê duyệt, #REJECTED: Từ chối');
      $table->text('approval_notes')->nullable()->comment('Ghi chú phê duyệt|' . ControlTypeEnum::TEXTAREA->value);

      // PDF
      $table->bigInteger('pdf_template_id')->unsigned()->nullable()->comment('Mẫu PDF');
      $table->string('pdf_url', 500)->nullable()->comment('URL PDF|' . ControlTypeEnum::TEXT->value);
      $table->timestamp('pdf_generated_at')->nullable()->comment('Thời gian tạo PDF|datetime');

      // Meta
      $table->string('tags', 500)->nullable()->comment('Tags|' . ControlTypeEnum::TEXT->value);
      $table->string('source', 100)->nullable()->comment('Nguồn|' . ControlTypeEnum::ENUM->value . '#WEB: Web, #MOBILE: Mobile, #API: API, #IMPORT: Nhập khẩu');
      $table->bigInteger('campaign_id')->unsigned()->nullable()->comment('Chiến dịch');
      $table->integer('sort_order')->nullable()->comment('Thứ tự|' . ControlTypeEnum::NUMBER->value);

      // Foreign keys
      $table->bigInteger('customer_id')->unsigned()->nullable()->comment('Khách hàng|select[id,customer_name]');
      $table->foreign('customer_id')->references('id')->on('crm_customers')->onDelete('set null');

      $table->bigInteger('contact_id')->unsigned()->nullable()->comment('Người liên hệ|select[id,full_name]');
      $table->foreign('contact_id')->references('id')->on('crm_contacts')->onDelete('set null');

      $table->bigInteger('opportunity_id')->unsigned()->nullable()->comment('Cơ hội|select[id,opportunity_name]');
      $table->foreign('opportunity_id')->references('id')->on('crm_opportunities')->onDelete('set null');

      $table->bigInteger('assigned_to_id')->unsigned()->nullable()->comment('Giao cho|select[id,full_name]');
      $table->foreign('assigned_to_id')->references('id')->on('acl_users')->onDelete('set null');

      $table->bigInteger('approved_by_id')->unsigned()->nullable()->comment('Phê duyệt bởi|select[id,full_name]');
      $table->foreign('approved_by_id')->references('id')->on('acl_users')->onDelete('set null');

      // Log columns
      $this->addLogColumns($table);
    });

    $this->AddTableComment('Báo giá CRM');
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists($this->table);
  }
};
