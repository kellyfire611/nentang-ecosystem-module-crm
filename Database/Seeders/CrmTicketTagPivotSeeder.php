<?php

namespace Modules\Crm\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CrmTicketTagPivotSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $faker = \Faker\Factory::create('vi_VN');
    $list = [];
    
    // Get all tickets
    $tickets = DB::table('crm_tickets')
      ->select('id', 'priority', 'status', 'category_id', 'created_at')
      ->get();
    
    $tagIds = DB::table('crm_ticket_tags')->pluck('id')->toArray();
    
    foreach ($tickets as $ticket) {
      // Each ticket gets 1-4 tags
      $numTags = $faker->numberBetween(1, 4);
      $selectedTags = $faker->randomElements($tagIds, $numTags);
      
      foreach ($selectedTags as $tagId) {
        // Check if combination already exists to avoid duplicates
        $exists = collect($list)->contains(function($item) use ($ticket, $tagId) {
          return $item['ticket_id'] === $ticket->id && $item['tag_id'] === $tagId;
        });
        
        if (!$exists) {
          $isAutoTagged = $faker->boolean(30);
          
          $list[] = [
            'ticket_id' => $ticket->id,
            'tag_id' => $tagId,
            'tagged_by' => $isAutoTagged ? null : 1,
            'tagged_at' => $ticket->created_at,
            'is_auto_tagged' => $isAutoTagged,
          ];
        }
      }
    }

    DB::table('crm_ticket_tag_pivot')->insert($list);
    
    // Update usage_count for tags
    foreach ($tagIds as $tagId) {
      $count = collect($list)->where('tag_id', $tagId)->count();
      if ($count > 0) {
        DB::table('crm_ticket_tags')
          ->where('id', $tagId)
          ->update([
            'usage_count' => $count,
            'last_used_at' => now(),
          ]);
      }
    }
  }
}
