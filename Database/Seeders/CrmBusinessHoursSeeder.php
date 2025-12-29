<?php

namespace Modules\Crm\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CrmBusinessHoursSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $businessHours = [
      [
        'name' => 'Giờ làm việc tiêu chuẩn',
        'description' => 'Thứ 2 - Thứ 6: 8:00 - 17:30, nghỉ trưa 12:00 - 13:00',
        'timezone' => 'Asia/Ho_Chi_Minh',
        'status' => 'ACTIVE',
        'is_default' => true,
        'working_days' => json_encode([
          'monday' => ['enabled' => true, 'start' => '08:00', 'end' => '17:30', 'breaks' => [['start' => '12:00', 'end' => '13:00']]],
          'tuesday' => ['enabled' => true, 'start' => '08:00', 'end' => '17:30', 'breaks' => [['start' => '12:00', 'end' => '13:00']]],
          'wednesday' => ['enabled' => true, 'start' => '08:00', 'end' => '17:30', 'breaks' => [['start' => '12:00', 'end' => '13:00']]],
          'thursday' => ['enabled' => true, 'start' => '08:00', 'end' => '17:30', 'breaks' => [['start' => '12:00', 'end' => '13:00']]],
          'friday' => ['enabled' => true, 'start' => '08:00', 'end' => '17:30', 'breaks' => [['start' => '12:00', 'end' => '13:00']]],
          'saturday' => ['enabled' => false, 'start' => null, 'end' => null, 'breaks' => []],
          'sunday' => ['enabled' => false, 'start' => null, 'end' => null, 'breaks' => []],
        ]),
        'holidays' => json_encode([
          ['date' => '2025-01-01', 'name' => 'Tết Dương lịch'],
          ['date' => '2025-01-28', 'name' => 'Tết Nguyên Đán'],
          ['date' => '2025-01-29', 'name' => 'Tết Nguyên Đán'],
          ['date' => '2025-01-30', 'name' => 'Tết Nguyên Đán'],
          ['date' => '2025-01-31', 'name' => 'Tết Nguyên Đán'],
          ['date' => '2025-02-01', 'name' => 'Tết Nguyên Đán'],
          ['date' => '2025-04-10', 'name' => 'Giỗ Tổ Hùng Vương'],
          ['date' => '2025-04-30', 'name' => 'Ngày Giải phóng miền Nam'],
          ['date' => '2025-05-01', 'name' => 'Ngày Quốc tế Lao động'],
          ['date' => '2025-09-02', 'name' => 'Quốc khánh'],
        ]),
        'special_working_days' => null,
        'is_24_7' => false,
        'created_at' => now(),
        'updated_at' => now(),
        'created_by_id' => 1,
      ],
      [
        'name' => 'Hỗ trợ 24/7',
        'description' => 'Hỗ trợ khẩn cấp hoạt động 24/7',
        'timezone' => 'Asia/Ho_Chi_Minh',
        'status' => 'ACTIVE',
        'is_default' => false,
        'working_days' => json_encode([
          'monday' => ['enabled' => true, 'start' => '00:00', 'end' => '23:59', 'breaks' => []],
          'tuesday' => ['enabled' => true, 'start' => '00:00', 'end' => '23:59', 'breaks' => []],
          'wednesday' => ['enabled' => true, 'start' => '00:00', 'end' => '23:59', 'breaks' => []],
          'thursday' => ['enabled' => true, 'start' => '00:00', 'end' => '23:59', 'breaks' => []],
          'friday' => ['enabled' => true, 'start' => '00:00', 'end' => '23:59', 'breaks' => []],
          'saturday' => ['enabled' => true, 'start' => '00:00', 'end' => '23:59', 'breaks' => []],
          'sunday' => ['enabled' => true, 'start' => '00:00', 'end' => '23:59', 'breaks' => []],
        ]),
        'holidays' => null,
        'special_working_days' => null,
        'is_24_7' => true,
        'created_at' => now(),
        'updated_at' => now(),
        'created_by_id' => 1,
      ],
      [
        'name' => 'Giờ làm việc mở rộng',
        'description' => 'Thứ 2 - Thứ 7: 8:00 - 20:00',
        'timezone' => 'Asia/Ho_Chi_Minh',
        'status' => 'ACTIVE',
        'is_default' => false,
        'working_days' => json_encode([
          'monday' => ['enabled' => true, 'start' => '08:00', 'end' => '20:00', 'breaks' => [['start' => '12:00', 'end' => '13:00']]],
          'tuesday' => ['enabled' => true, 'start' => '08:00', 'end' => '20:00', 'breaks' => [['start' => '12:00', 'end' => '13:00']]],
          'wednesday' => ['enabled' => true, 'start' => '08:00', 'end' => '20:00', 'breaks' => [['start' => '12:00', 'end' => '13:00']]],
          'thursday' => ['enabled' => true, 'start' => '08:00', 'end' => '20:00', 'breaks' => [['start' => '12:00', 'end' => '13:00']]],
          'friday' => ['enabled' => true, 'start' => '08:00', 'end' => '20:00', 'breaks' => [['start' => '12:00', 'end' => '13:00']]],
          'saturday' => ['enabled' => true, 'start' => '08:00', 'end' => '20:00', 'breaks' => [['start' => '12:00', 'end' => '13:00']]],
          'sunday' => ['enabled' => false, 'start' => null, 'end' => null, 'breaks' => []],
        ]),
        'holidays' => null,
        'special_working_days' => null,
        'is_24_7' => false,
        'created_at' => now(),
        'updated_at' => now(),
        'created_by_id' => 1,
      ],
    ];

    DB::table('crm_business_hours')->insert($businessHours);
  }
}
