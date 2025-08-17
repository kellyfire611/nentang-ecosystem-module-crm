<?php

return [

  'attributes' => [
        'id' => 'ID', // 
        'crm_code' => 'Mã', // 
        'crm_name' => 'Tên', // 
        'crm_description' => 'Diễn giải', // 
        'crm_status' => 'Trạng thái', // #active: đang hoạt động; #deactive: ngừng hoạt động
        'crm_image' => 'Ảnh minh họa', // 
        'created_at' => 'Thời điểm tạo', // 
        'updated_at' => 'Thời điểm cập nhật', // 
        'deleted_at' => 'Thời điểm xóa', // 
        'created_by_id' => 'Người tạo', // 
        'updated_by_id' => 'Người cập nhật', // 
        'deleted_by_id' => 'Người xóa', // 
      ],

  'table' => [
    'title' => 'Danh sách Phần mềm',
  ],

  'alerts' => [
    'created' => 'Tạo Phần mềm mới thành công!',
    'updated' => 'Phần mềm đã được cập nhật.',
    'deleted' => 'Phần mềm đã được chuyển vào thùng rác.',
    'deleted_permanently' => 'Phần mềm đã được xóa vĩnh viễn.',
    'restored'  => 'Phần mềm đã được khôi phục.',
    'delete_permanently_failed' => 'Xóa vĩnh viễn Phần mềm bị thất bại.',
    'delete_permanently_failed_foreign_key' => 'Không thể xóa vĩnh viễn Phần mềm do đang được sử dụng.',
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
    'management'    => 'Quản lý Phần mềm',
    'create'    => 'Tạo mới Phần mềm',
    'edit'    => 'Cập nhật Phần mềm',
    'show'    => 'Xem thông tin Phần mềm',
    'no_records'    => 'Không có dữ liệu Phần mềm',
  ],

  'validation' => [
    'attributes' => [
            'id' => 'ID',
            'crm_code' => 'Mã',
            'crm_name' => 'Tên',
            'crm_description' => 'Diễn giải',
            'crm_status' => 'Trạng thái',
            'crm_image' => 'Ảnh minh họa',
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
