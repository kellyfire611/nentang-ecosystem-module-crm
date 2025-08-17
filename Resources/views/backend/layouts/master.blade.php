@extends('core::backend.layouts.layoutMaster')

@section('title')
  @yield('module-title')
@endsection

@section('page-style')
  {{ module_vite('build-cms', 'Resources/assets/sass/app.scss') }}
  @stack('module-page-style-before')
  @yield('module-page-style')
  @stack('module-page-style-after')
@endsection

@section('content')
  @yield('module-content')
@endsection

@section('page-script')
  {{ module_vite('build-cms', 'Resources/assets/js/app.js') }}
  @stack('module-page-script-before')
  @yield('module-page-script')
  @stack('module-page-script-after')
@endsection
{{-- 
@section('page-script')
  <?php
  $globalDataForJs = [
      'APP_WP_URL' => env('APP_WP_URL'),
      'APP_URL' => env('APP_URL'),
      'APP_DOMAIN' => env('APP_DOMAIN'),
      'DEFAULT_IMG' => env('DEFAULT_IMG'),
      'DEFAULT_IMG_ALT' => env('DEFAULT_IMG_ALT'),
  ];
  $globalJsStatements = ntwp_add_global_data_from_server_to_js($globalDataForJs);
  ?>
  <script>
    {!! $globalJsStatements !!}
  </script>

  <script src="{{ asset(mix('modules/crm/js/core/crm.js')) }}"></script>
  @yield('module-page-script')
@endsection 
--}}
