<?php

use Modules\Core\Database\Migrations\Base\BaseMigration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Core\Enums\ControlTypeEnum;

return new class extends BaseMigration
{
  protected $table = 'crm_ticket_tag_pivot';

  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create($this->table, function (Blueprint $table) {
      // Foreign keys
      $table->bigInteger('ticket_id')->unsigned()->comment('Ticket');
      $table->foreign('ticket_id')->references('id')->on('crm_tickets')->onDelete('cascade');

      $table->bigInteger('tag_id')->unsigned()->comment('Tag');
      $table->foreign('tag_id')->references('id')->on('crm_ticket_tags')->onDelete('cascade');

      // Tagged info
      $table->bigInteger('tagged_by')->unsigned()->nullable()->comment('Người gắn tag');
      $table->foreign('tagged_by')->references('id')->on('acl_users')->onDelete('set null');
      
      $table->timestamp('tagged_at')->nullable()->comment('Thời gian gắn tag');

      // Auto-tagged
      $table->boolean('is_auto_tagged')->nullable()->default(false)->comment('Tự động gắn');

      // Primary key
      $table->primary(['ticket_id', 'tag_id']);

      // Indexes
      $table->index('tag_id');
      $table->index('tagged_at');
    });

    $this->AddTableComment('Quan hệ Ticket - Tag');
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists($this->table);
  }
};
