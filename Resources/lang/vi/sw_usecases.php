<?php

return [

  'attributes' => [
        'id' => 'ID', // 
        'usecase_name' => 'Tên', // 
        'usecase_description' => 'Diễn giải', // 
        'usecase_status' => 'Trạng thái', // #active: đang hoạt động; #deactive: ngừng hoạt động
        'usecase_image' => 'Ảnh minh họa', // 
        'usecase_requirement_level' => 'Mức độ cần thiết', // 
        'usecase_complexity_level' => 'Mức độ (phức tạp)', // 
        'actor_ids' => 'Các tác nhân liên quan', // 
        'usecase_group_id' => 'Thuộc group nào?', // 
        'crm_id' => 'Thuộc phần mềm nào?', // 
        'created_at' => 'Thời điểm tạo', // 
        'updated_at' => 'Thời điểm cập nhật', // 
        'deleted_at' => 'Thời điểm xóa', // 
        'created_by_id' => 'Người tạo', // 
        'updated_by_id' => 'Người cập nhật', // 
        'deleted_by_id' => 'Người xóa', // 
      ],

  'table' => [
    'title' => 'Danh sách Chức năng use case',
  ],

  'alerts' => [
    'created' => 'Tạo Chức năng use case mới thành công!',
    'updated' => 'Chức năng use case đã được cập nhật.',
    'deleted' => 'Chức năng use case đã được chuyển vào thùng rác.',
    'deleted_permanently' => 'Chức năng use case đã được xóa vĩnh viễn.',
    'restored'  => 'Chức năng use case đã được khôi phục.',
    'delete_permanently_failed' => 'Xóa vĩnh viễn Chức năng use case bị thất bại.',
    'delete_permanently_failed_foreign_key' => 'Không thể xóa vĩnh viễn Chức năng use case do đang được sử dụng.',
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
    'management'    => 'Quản lý Chức năng use case',
    'create'    => 'Tạo mới Chức năng use case',
    'edit'    => 'Cập nhật Chức năng use case',
    'show'    => 'Xem thông tin Chức năng use case',
    'no_records'    => 'Không có dữ liệu Chức năng use case',
  ],

  'validation' => [
    'attributes' => [
            'id' => 'ID',
            'usecase_name' => 'Tên',
            'usecase_description' => 'Diễn giải',
            'usecase_status' => 'Trạng thái',
            'usecase_image' => 'Ảnh minh họa',
            'usecase_requirement_level' => 'Mức độ cần thiết',
            'usecase_complexity_level' => 'Mức độ (phức tạp)',
            'actor_ids' => 'Các tác nhân liên quan',
            'usecase_group_id' => 'Thuộc group nào?',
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
