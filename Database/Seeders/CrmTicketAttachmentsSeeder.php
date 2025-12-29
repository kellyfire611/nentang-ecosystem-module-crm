<?php

namespace Modules\Crm\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CrmTicketAttachmentsSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $faker = \Faker\Factory::create('vi_VN');
    $list = [];
    
    $fileTypes = [
      ['ext' => 'png', 'mime' => 'image/png', 'type' => 'IMAGE'],
      ['ext' => 'jpg', 'mime' => 'image/jpeg', 'type' => 'IMAGE'],
      ['ext' => 'jpeg', 'mime' => 'image/jpeg', 'type' => 'IMAGE'],
      ['ext' => 'pdf', 'mime' => 'application/pdf', 'type' => 'DOCUMENT'],
      ['ext' => 'docx', 'mime' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'type' => 'DOCUMENT'],
      ['ext' => 'xlsx', 'mime' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'type' => 'DOCUMENT'],
      ['ext' => 'txt', 'mime' => 'text/plain', 'type' => 'DOCUMENT'],
      ['ext' => 'mp4', 'mime' => 'video/mp4', 'type' => 'VIDEO'],
    ];
    
    $fileNames = [
      'screenshot-error',
      'invoice',
      'contract',
      'payment-proof',
      'id-card',
      'business-license',
      'error-log',
      'system-info',
      'proposal',
      'quotation',
      'manual',
      'guide',
      'report',
      'specification',
      'bug-report',
    ];
    
    // Get conversations with attachments
    $conversations = DB::table('crm_ticket_conversations')
      ->where('has_attachments', true)
      ->select('id', 'ticket_id', 'attachment_count', 'created_at', 'user_id')
      ->get();
    
    foreach ($conversations as $conversation) {
      for ($i = 0; $i < $conversation->attachment_count; $i++) {
        $fileType = $faker->randomElement($fileTypes);
        $baseName = $faker->randomElement($fileNames);
        $fileName = $baseName . '-' . $faker->numberBetween(1000, 9999) . '.' . $fileType['ext'];
        $originalName = $baseName . '.' . $fileType['ext'];
        $filePath = 'tickets/' . $conversation->ticket_id . '/' . $fileName;
        $fileUrl = 'storage/' . $filePath;
        $fileSize = $faker->numberBetween(50000, 5000000); // 50KB to 5MB
        
        $row = [
          'ticket_id' => $conversation->ticket_id,
          'conversation_id' => $conversation->id,
          'file_name' => $fileName,
          'file_original_name' => $originalName,
          'file_path' => $filePath,
          'file_url' => $fileUrl,
          'file_type' => $fileType['ext'],
          'mime_type' => $fileType['mime'],
          'file_size' => $fileSize,
          'attachment_type' => $fileType['type'],
          'image_width' => $fileType['type'] === 'IMAGE' ? $faker->numberBetween(800, 1920) : null,
          'image_height' => $fileType['type'] === 'IMAGE' ? $faker->numberBetween(600, 1080) : null,
          'thumbnail_url' => $fileType['type'] === 'IMAGE' ? $fileUrl . '?thumb=1' : null,
          'uploaded_by' => $conversation->user_id,
          'is_public' => false,
          'access_token' => bin2hex(random_bytes(16)),
          'is_scanned' => true,
          'is_safe' => $faker->boolean(95),
          'scan_result' => $faker->boolean(95) ? 'Clean' : 'Suspicious',
          'description' => $faker->boolean(30) ? $faker->sentence() : null,
          'metadata' => null,
          'created_at' => $conversation->created_at,
          'updated_at' => $conversation->created_at,
          'created_by_id' => $conversation->user_id ?? 1,
        ];
        
        array_push($list, $row);
      }
    }
    
    // Also add some standalone ticket attachments (not linked to specific conversation)
    $tickets = DB::table('crm_tickets')
      ->whereIn('status', ['IN_PROGRESS', 'RESOLVED', 'CLOSED'])
      ->limit(10)
      ->select('id', 'created_at')
      ->get();
    
    foreach ($tickets as $ticket) {
      if ($faker->boolean(50)) {
        $fileType = $faker->randomElement($fileTypes);
        $baseName = $faker->randomElement($fileNames);
        $fileName = $baseName . '-ticket-' . $faker->numberBetween(1000, 9999) . '.' . $fileType['ext'];
        $originalName = $baseName . '.' . $fileType['ext'];
        $filePath = 'tickets/' . $ticket->id . '/' . $fileName;
        $fileUrl = 'storage/' . $filePath;
        $fileSize = $faker->numberBetween(50000, 5000000);
        
        $row = [
          'ticket_id' => $ticket->id,
          'conversation_id' => null,
          'file_name' => $fileName,
          'file_original_name' => $originalName,
          'file_path' => $filePath,
          'file_url' => $fileUrl,
          'file_type' => $fileType['ext'],
          'mime_type' => $fileType['mime'],
          'file_size' => $fileSize,
          'attachment_type' => $fileType['type'],
          'image_width' => $fileType['type'] === 'IMAGE' ? $faker->numberBetween(800, 1920) : null,
          'image_height' => $fileType['type'] === 'IMAGE' ? $faker->numberBetween(600, 1080) : null,
          'thumbnail_url' => $fileType['type'] === 'IMAGE' ? $fileUrl . '?thumb=1' : null,
          'uploaded_by' => 1,
          'is_public' => false,
          'access_token' => bin2hex(random_bytes(16)),
          'is_scanned' => true,
          'is_safe' => true,
          'scan_result' => 'Clean',
          'description' => 'Tài liệu đính kèm ticket',
          'metadata' => null,
          'created_at' => $ticket->created_at,
          'updated_at' => $ticket->created_at,
          'created_by_id' => 1,
        ];
        
        array_push($list, $row);
      }
    }

    if (!empty($list)) {
      DB::table('crm_ticket_attachments')->insert($list);
    }
  }
}
