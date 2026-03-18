<?php

namespace Modules\Crm\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CrmTicketReviewsSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $faker = \Faker\Factory::create('vi_VN');
    $list = [];
    
    $positiveComments = [
      'Rất hài lòng với dịch vụ hỗ trợ. Nhân viên nhiệt tình và giải quyết nhanh chóng.',
      'Cảm ơn team đã hỗ trợ tận tình. Vấn đề đã được giải quyết hoàn toàn.',
      'Dịch vụ tuyệt vời! Phản hồi nhanh và chuyên nghiệp.',
      'Rất ấn tượng với tốc độ xử lý. Nhân viên rất am hiểu sản phẩm.',
      'Hỗ trợ tốt, giải thích dễ hiểu. Cảm ơn nhiều!',
    ];
    
    $neutralComments = [
      'Vấn đề đã được giải quyết nhưng hơi lâu.',
      'Nhân viên nhiệt tình nhưng cần cải thiện thời gian phản hồi.',
      'Được hỗ trợ tốt, mong cải thiện thêm về quy trình.',
      'Ổn, nhưng mong có thêm tài liệu hướng dẫn chi tiết hơn.',
    ];
    
    $negativeComments = [
      'Thời gian xử lý quá lâu. Phải chờ đợi nhiều.',
      'Không hài lòng với thái độ nhân viên.',
      'Vấn đề vẫn chưa được giải quyết triệt để.',
      'Phải liên hệ nhiều lần mới được hỗ trợ.',
    ];
    
    $whatWentWell = [
      'Nhân viên nhiệt tình, phản hồi nhanh',
      'Giải quyết vấn đề hiệu quả',
      'Thái độ chuyên nghiệp',
      'Hướng dẫn chi tiết, dễ hiểu',
      'Liên hệ và theo dõi đều đặn',
    ];
    
    $whatToImprove = [
      'Cần cải thiện thời gian phản hồi',
      'Nên có thêm tài liệu hướng dẫn',
      'Cần đào tạo thêm về sản phẩm',
      'Hệ thống cần nâng cấp để ổn định hơn',
      'Cần thêm kênh hỗ trợ khẩn cấp',
    ];
    
    // Get closed tickets that are rated
    $tickets = DB::table('crm_tickets')
      ->where('is_rated', true)
      ->where('status', 'CLOSED')
      ->select('id', 'rated_at', 'customer_id')
      ->get();
    
    foreach ($tickets as $ticket) {
      // Generate rating (biased towards positive)
      $rating = $faker->numberBetween(1, 100);
      if ($rating <= 60) {
        $stars = 5;
        $sentiment = 'POSITIVE';
        $comment = $faker->randomElement($positiveComments);
      } elseif ($rating <= 85) {
        $stars = 4;
        $sentiment = 'POSITIVE';
        $comment = $faker->randomElement($positiveComments);
      } elseif ($rating <= 95) {
        $stars = 3;
        $sentiment = 'NEUTRAL';
        $comment = $faker->randomElement($neutralComments);
      } else {
        $stars = $faker->randomElement([1, 2]);
        $sentiment = 'NEGATIVE';
        $comment = $faker->randomElement($negativeComments);
      }
      
      // NPS score (0-10)
      $npsScore = match($stars) {
        5 => $faker->numberBetween(9, 10),
        4 => $faker->numberBetween(7, 8),
        3 => $faker->numberBetween(5, 7),
        2 => $faker->numberBetween(3, 5),
        1 => $faker->numberBetween(0, 3),
      };
      
      $npsCategory = match(true) {
        $npsScore >= 9 => 'PROMOTER',
        $npsScore >= 7 => 'PASSIVE',
        default => 'DETRACTOR',
      };
      
      $sentimentScore = match($sentiment) {
        'POSITIVE' => $faker->randomFloat(2, 0.7, 1.0),
        'NEUTRAL' => $faker->randomFloat(2, 0.4, 0.6),
        'NEGATIVE' => $faker->randomFloat(2, 0.0, 0.3),
      };
      
      $row = [
        'ticket_id' => $ticket->id,
        'rating' => $stars,
        'comment' => $comment,
        'agent_attitude_rating' => $stars >= 4 ? $faker->numberBetween(4, 5) : $faker->numberBetween(2, 4),
        'response_time_rating' => $stars >= 4 ? $faker->numberBetween(4, 5) : $faker->numberBetween(2, 4),
        'solution_quality_rating' => $stars >= 4 ? $faker->numberBetween(4, 5) : $faker->numberBetween(2, 4),
        'communication_rating' => $stars >= 4 ? $faker->numberBetween(4, 5) : $faker->numberBetween(2, 4),
        'reviewed_by' => null, // Customer review
        'reviewer_name' => null,
        'reviewer_email' => null,
        'what_went_well' => $stars >= 4 ? $faker->randomElement($whatWentWell) : null,
        'what_to_improve' => $stars <= 3 ? $faker->randomElement($whatToImprove) : null,
        'nps_score' => $npsScore,
        'nps_category' => $npsCategory,
        'would_recommend' => $stars >= 4,
        'review_tags' => null,
        'sentiment' => $sentiment,
        'sentiment_score' => $sentimentScore,
        'status' => 'PUBLISHED',
        'is_public' => $stars >= 4 ? true : false,
        'company_response' => ($stars <= 2 && $faker->boolean(70)) ? 'Cảm ơn bạn đã phản hồi. Chúng tôi xin lỗi về trải nghiệm không tốt và sẽ cải thiện dịch vụ.' : null,
        'responded_by' => ($stars <= 2 && $faker->boolean(70)) ? 1 : null,
        'responded_at' => ($stars <= 2 && $faker->boolean(70)) ? \Carbon\Carbon::parse($ticket->rated_at)->addHours($faker->numberBetween(2, 24)) : null,
        'custom_fields' => null,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s'),
        'created_by_id' => $ticket->customer_id,
      ];
      
      array_push($list, $row);
    }

    if (!empty($list)) {
      DB::table('crm_ticket_reviews')->insert($list);
    }
  }
}
