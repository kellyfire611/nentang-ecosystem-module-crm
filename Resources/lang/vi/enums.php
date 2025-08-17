<?php

use Modules\Crm\Enums\PracticeStatus;

return [

  PracticeStatus::class => [
    PracticeStatus::Status_Publish => 'Công khai',
    PracticeStatus::Status_Future => 'Tương lai',
    PracticeStatus::Status_Draft => 'Bản nháp',
    PracticeStatus::Status_Pending => 'Đang soạn thảo',
    PracticeStatus::Status_Private => 'Riêng tư',
    PracticeStatus::Status_Trash => 'Thùng rác',
    PracticeStatus::Status_Auto_Draft => 'Tự động lưu nháp',
  ],

];
