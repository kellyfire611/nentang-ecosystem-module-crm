<?php

return [

  'attributes' => [
        'id' => 'ID', // 
        'transaction_name' => 'Tên', // 
        'transaction_description' => 'Diễn giải', // 
        'transaction_status' => 'Trạng thái', // #active: đang hoạt động; #deactive: ngừng hoạt động
        'transaction_image' => 'Ảnh minh họa', // 
        'transaction_requirement_level' => 'Mức độ cần thiết', // 
        'transaction_complexity_level' => 'Mức độ (phức tạp)', // 
        'actor_ids' => 'Các tác nhân liên quan', // 
        'usecase_id' => 'Thuộc usecase nào?', // 
        'crm_id' => 'Thuộc phần mềm nào?', // 
        'created_at' => 'Thời điểm tạo', // 
        'updated_at' => 'Thời điểm cập nhật', // 
        'deleted_at' => 'Thời điểm xóa', // 
        'created_by_id' => 'Người tạo', // 
        'updated_by_id' => 'Người cập nhật', // 
        'deleted_by_id' => 'Người xóa', // 
      ],

  'table' => [
    'title' => 'Danh sách Trường hợp sử dụng',
  ],

  'alerts' => [
    'created' => 'Tạo Trường hợp sử dụng mới thành công!',
    'updated' => 'Trường hợp sử dụng đã được cập nhật.',
    'deleted' => 'Trường hợp sử dụng đã được chuyển vào thùng rác.',
    'deleted_permanently' => 'Trường hợp sử dụng đã được xóa vĩnh viễn.',
    'restored'  => 'Trường hợp sử dụng đã được khôi phục.',
    'delete_permanently_failed' => 'Xóa vĩnh viễn Trường hợp sử dụng bị thất bại.',
    'delete_permanently_failed_foreign_key' => 'Không thể xóa vĩnh viễn Trường hợp sử dụng do đang được sử dụng.',
  ],

  'buttons' => [
    'activate' => 'Activate',
    'change_password' => 'Change Password',
    'clear_session' => 'Clear Session',
    'confirm' => 'Confirm',
    'deactivate' => 'Deactivate',
    'delete_permanently' => 'Delete Permanently',
    'login_as' => 'Login As :user',
    'resend_email' => 'Resend Confirmation E-mail',
    'restore_user' => 'Restore User',
    'unconfirm' => 'Un-confirm',
    'unlink' => 'Unlink',
  ],

  'exceptions' => [],

  'labels'    => [
    'management'    => 'Quản lý Trường hợp sử dụng',
    'create'    => 'Tạo mới Trường hợp sử dụng',
    'edit'    => 'Cập nhật Trường hợp sử dụng',
    'show'    => 'Xem thông tin Trường hợp sử dụng',
    'no_records'    => 'Không có dữ liệu Trường hợp sử dụng',
  ],

  'validation' => [
    'attributes' => [
            'id' => 'ID',
            'transaction_name' => 'Tên',
            'transaction_description' => 'Diễn giải',
            'transaction_status' => 'Trạng thái',
            'transaction_image' => 'Ảnh minh họa',
            'transaction_requirement_level' => 'Mức độ cần thiết',
            'transaction_complexity_level' => 'Mức độ (phức tạp)',
            'actor_ids' => 'Các tác nhân liên quan',
            'usecase_id' => 'Thuộc usecase nào?',
            'crm_id' => 'Thuộc phần mềm nào?',
            'created_at' => 'Thời điểm tạo',
            'updated_at' => 'Thời điểm cập nhật',
            'deleted_at' => 'Thời điểm xóa',
            'created_by_id' => 'Người tạo',
            'updated_by_id' => 'Người cập nhật',
            'deleted_by_id' => 'Người xóa',
          ],
  ],

  'sidebar' => [
    'title'  => 'Title',
  ],

  'tabs' => [
    'name'    => 'name',
    'content'   => [
      'overview' => [
        'name'    => 'name',
        'created_at'    => 'Ngày khởi tạo',
        'last_updated'  => 'Lần cập nhật cuối'
      ],
    ],
  ],

  'menus' => [
    'main' => 'Practice',
    'all' => 'All',
    'create' => 'Create',
    'deleted' => 'Deleted',
  ],

  'strings' => [],
];
