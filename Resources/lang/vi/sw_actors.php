<?php

return [

  'attributes' => [
        'id' => 'ID', // 
        'actor_code' => 'Mã', // 
        'actor_name' => 'Tên', // 
        'actor_description' => 'Diễn giải', // 
        'actor_status' => 'Trạng thái', // #active: đang hoạt động; #deactive: ngừng hoạt động
        'actor_image' => 'Ảnh minh họa', // 
        'created_at' => 'Thời điểm tạo', // 
        'updated_at' => 'Thời điểm cập nhật', // 
        'deleted_at' => 'Thời điểm xóa', // 
        'created_by_id' => 'Người tạo', // 
        'updated_by_id' => 'Người cập nhật', // 
        'deleted_by_id' => 'Người xóa', // 
      ],

  'table' => [
    'title' => 'Danh sách Tác nhân',
  ],

  'alerts' => [
    'created' => 'Tạo Tác nhân mới thành công!',
    'updated' => 'Tác nhân đã được cập nhật.',
    'deleted' => 'Tác nhân đã được chuyển vào thùng rác.',
    'deleted_permanently' => 'Tác nhân đã được xóa vĩnh viễn.',
    'restored'  => 'Tác nhân đã được khôi phục.',
    'delete_permanently_failed' => 'Xóa vĩnh viễn Tác nhân bị thất bại.',
    'delete_permanently_failed_foreign_key' => 'Không thể xóa vĩnh viễn Tác nhân do đang được sử dụng.',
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
    'management'    => 'Quản lý Tác nhân',
    'create'    => 'Tạo mới Tác nhân',
    'edit'    => 'Cập nhật Tác nhân',
    'show'    => 'Xem thông tin Tác nhân',
    'no_records'    => 'Không có dữ liệu Tác nhân',
  ],

  'validation' => [
    'attributes' => [
            'id' => 'ID',
            'actor_code' => 'Mã',
            'actor_name' => 'Tên',
            'actor_description' => 'Diễn giải',
            'actor_status' => 'Trạng thái',
            'actor_image' => 'Ảnh minh họa',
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
