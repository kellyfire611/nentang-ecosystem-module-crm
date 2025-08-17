<?php

return [

  'attributes' => [
        'id' => 'ID', // 
        'usecase_group_name' => 'Tên', // 
        'usecase_group_description' => 'Diễn giải', // 
        'usecase_group_status' => 'Trạng thái', // #active: đang hoạt động; #deactive: ngừng hoạt động
        'usecase_group_image' => 'Ảnh minh họa', // 
        'parent_path' => 'Cây quan hệ', // 
        'parent_id' => 'Thuộc cha nào?', // 
        'crm_id' => 'Thuộc phần mềm nào?', // 
        'created_at' => 'Thời điểm tạo', // 
        'updated_at' => 'Thời điểm cập nhật', // 
        'deleted_at' => 'Thời điểm xóa', // 
        'created_by_id' => 'Người tạo', // 
        'updated_by_id' => 'Người cập nhật', // 
        'deleted_by_id' => 'Người xóa', // 
      ],

  'table' => [
    'title' => 'Danh sách Nhóm chức năng use case',
  ],

  'alerts' => [
    'created' => 'Tạo Nhóm chức năng use case mới thành công!',
    'updated' => 'Nhóm chức năng use case đã được cập nhật.',
    'deleted' => 'Nhóm chức năng use case đã được chuyển vào thùng rác.',
    'deleted_permanently' => 'Nhóm chức năng use case đã được xóa vĩnh viễn.',
    'restored'  => 'Nhóm chức năng use case đã được khôi phục.',
    'delete_permanently_failed' => 'Xóa vĩnh viễn Nhóm chức năng use case bị thất bại.',
    'delete_permanently_failed_foreign_key' => 'Không thể xóa vĩnh viễn Nhóm chức năng use case do đang được sử dụng.',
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
    'management'    => 'Quản lý Nhóm chức năng use case',
    'create'    => 'Tạo mới Nhóm chức năng use case',
    'edit'    => 'Cập nhật Nhóm chức năng use case',
    'show'    => 'Xem thông tin Nhóm chức năng use case',
    'no_records'    => 'Không có dữ liệu Nhóm chức năng use case',
  ],

  'validation' => [
    'attributes' => [
            'id' => 'ID',
            'usecase_group_name' => 'Tên',
            'usecase_group_description' => 'Diễn giải',
            'usecase_group_status' => 'Trạng thái',
            'usecase_group_image' => 'Ảnh minh họa',
            'parent_path' => 'Cây quan hệ',
            'parent_id' => 'Thuộc cha nào?',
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
