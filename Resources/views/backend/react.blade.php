@extends('crm::backend.layouts.master')

@section('title', 'Crm React')

@section('vendor-style')
  <!-- vendor css files -->
  {{ module_vite('build-core', 'Resources/vuexy/assets/vendor/libs/flatpickr/flatpickr.scss') }};
@endsection
@section('page-style')
  <!-- Page css files -->
@endsection

@section('breadcrumb-links')
@endsection

@section('content')
  <div id="admin-root"></div>
@endsection

<!-- Vendor Scripts -->
@section('vendor-script')
  {{ module_vite('build-core', 'Resources/vuexy/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}
  {{ module_vite('build-core', 'Resources/vuexy/assets/vendor/libs/moment/moment.js') }}
  {{ module_vite('build-core', 'Resources/vuexy/assets/vendor/libs/flatpickr/flatpickr.js') }}
  {{ module_vite('build-core', 'Resources/vuexy/assets/vendor/libs/@form-validation/popular.js') }}
  {{ module_vite('build-core', 'Resources/vuexy/assets/vendor/libs/@form-validation/bootstrap5.js') }}
  {{ module_vite('build-core', 'Resources/vuexy/assets/vendor/libs/@form-validation/auto-focus.js') }}
  {{ module_vite('build-core', 'Resources/vuexy/assets/js/cards-actions.js') }}
  
  {{ module_vite('build-crm', 'Resources/assets/js/react/crm-backend.jsx') }}
@endsection

@section('page-script')
  {{-- Page js files --}}
@endsection
