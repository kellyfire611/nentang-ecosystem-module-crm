<?php

use Modules\Core\Database\Migrations\Base\BaseMigration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Core\Enums\ControlTypeEnum;

return new class extends BaseMigration
{
  protected $table = 'crm_ticket_reviews';

  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create($this->table, function (Blueprint $table) {
      // Primary key
      $table->bigIncrements('id')->comment('ID|' . ControlTypeEnum::NUMBER->value);

      // Ticket reference (unique - one review per ticket)
      $table->bigInteger('ticket_id')->unsigned()->unique()->comment('Ticket|select[id,ticket_code]');
      $table->foreign('ticket_id')->references('id')->on('crm_tickets')->onDelete('cascade');

      // Rating
      $table->integer('rating')->comment('Đánh giá (1-5 sao)|' . ControlTypeEnum::NUMBER->value);
      $table->text('comment')->nullable()->comment('Nhận xét|' . ControlTypeEnum::TEXTAREA->value);

      // Detailed ratings (optional)
      $table->integer('agent_attitude_rating')->nullable()->comment('Thái độ nhân viên (1-5)|' . ControlTypeEnum::NUMBER->value);
      $table->integer('response_time_rating')->nullable()->comment('Thời gian phản hồi (1-5)|' . ControlTypeEnum::NUMBER->value);
      $table->integer('solution_quality_rating')->nullable()->comment('Chất lượng giải pháp (1-5)|' . ControlTypeEnum::NUMBER->value);
      $table->integer('communication_rating')->nullable()->comment('Giao tiếp (1-5)|' . ControlTypeEnum::NUMBER->value);

      // Review info
      $table->bigInteger('reviewed_by')->unsigned()->nullable()->comment('Người đánh giá|select[id,full_name]');
      $table->foreign('reviewed_by')->references('id')->on('acl_users')->onDelete('set null');

      // Customer info (for non-registered)
      $table->string('reviewer_name', 255)->nullable()->comment('Tên người đánh giá|' . ControlTypeEnum::TEXT->value);
      $table->string('reviewer_email', 255)->nullable()->comment('Email người đánh giá|' . ControlTypeEnum::TEXT->value);

      // Additional feedback
      $table->text('what_went_well')->nullable()->comment('Điều gì tốt|' . ControlTypeEnum::TEXTAREA->value);
      $table->text('what_to_improve')->nullable()->comment('Cần cải thiện|' . ControlTypeEnum::TEXTAREA->value);

      // NPS (Net Promoter Score)
      $table->integer('nps_score')->nullable()->comment('Điểm NPS (0-10)|' . ControlTypeEnum::NUMBER->value);
      $table->string('nps_category', 20)->nullable()->comment('Phân loại NPS|' . ControlTypeEnum::ENUM->value . '#DETRACTOR: Phản đối (0-6), #PASSIVE: Trung lập (7-8), #PROMOTER: Ủng hộ (9-10)');

      // Would recommend
      $table->boolean('would_recommend')->nullable()->comment('Sẽ giới thiệu|' . ControlTypeEnum::CHECKBOX->value);

      // Tags
      $table->string('review_tags', 500)->nullable()->comment('Thẻ đánh giá|' . ControlTypeEnum::TEXT->value);

      // Sentiment analysis (auto-generated)
      $table->string('sentiment', 50)->nullable()->comment('Cảm xúc|' . ControlTypeEnum::ENUM->value . '#POSITIVE: Tích cực, #NEUTRAL: Trung lập, #NEGATIVE: Tiêu cực');
      $table->decimal('sentiment_score', 5, 2)->nullable()->comment('Điểm cảm xúc|' . ControlTypeEnum::NUMBER->value);

      // Status
      $table->string('status', 50)->default('PUBLISHED')->comment('Trạng thái|' . ControlTypeEnum::ENUM->value . '#PUBLISHED: Đã công khai, #HIDDEN: Ẩn, #FLAGGED: Bị đánh dấu');
      $table->boolean('is_public')->nullable()->default(true)->comment('Hiển thị công khai|' . ControlTypeEnum::CHECKBOX->value);

      // Response from company
      $table->text('company_response')->nullable()->comment('Phản hồi từ công ty|' . ControlTypeEnum::TEXTAREA->value);
      $table->bigInteger('responded_by')->unsigned()->nullable()->comment('Người phản hồi|select[id,full_name]');
      $table->foreign('responded_by')->references('id')->on('acl_users')->onDelete('set null');
      $table->timestamp('responded_at')->nullable()->comment('Thời gian phản hồi|datetime');

      // Meta
      $table->json('custom_fields')->nullable()->comment('Trường tùy chỉnh');

      // Log columns
      $this->addLogColumns($table);

      // Indexes
      $table->index('rating');
      $table->index('nps_score');
      $table->index('sentiment');
      $table->index('status');
    });

    $this->AddTableComment('Đánh giá Ticket');
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists($this->table);
  }
};
