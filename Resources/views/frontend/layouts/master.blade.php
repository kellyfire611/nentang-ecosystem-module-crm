@extends('core::frontend.layouts.layoutMaster')

@section('title')
  @yield('module-title')
@endsection

@push('default-seo')
  @stack('module-default-seo')
@endpush

@push('custom-seo')
  @stack('module-custom-seo')
@endpush

@section('page-style')
  {{ module_vite('build-crm', 'Resources/assets/sass/app.scss') }}

  @stack('module-page-style-before')
  @yield('module-page-style')
  @stack('module-page-style-after')
@endsection

@section('content')
  <div class="container-xxl boxed p-2 mb-4 wing-container">
    @include('core::frontend.widgets._two_wings')
    {{-- @include('crm::frontend.widgets._notification_marquee') --}}

    @stack('breadcrumbs')

    @yield('module-content')
  </div>

  {{-- Fixed social share right menu --}}
  {{-- @if (is_mobile())
  @else
    @include('crm::frontend.widgets._fixed_social_share_right_menu', ['seoData' => $seoData])
  @endif --}}
@endsection

@section('page-script')
  {{ module_vite('build-crm', 'Resources/assets/js/app.js') }}

  @stack('module-page-script-before')
  @yield('module-page-script')
  @stack('module-page-script-after')
@endsection
