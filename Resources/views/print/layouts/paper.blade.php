@extends('core::print/layouts/paper')

@section('title')
  @yield('module-title')
@endsection

@section('paper-size')
  @yield('module-paper-size')
@endsection

@section('paper-class')
  @yield('module-paper-class')
@endsection

@section('page-style')
  {{ module_vite('build-crm', 'Resources/assets/sass/app-print.scss') }}

  @stack('module-page-style-before')
  @yield('module-page-style')
  @stack('module-page-style-after')
@endsection

@section('content')
  @include('crm::print.layouts.includes.header')
  @yield('module-content')
  @include('crm::print.layouts.includes.footer')
@endsection

@section('page-script')
  {{ module_vite('build-crm', 'Resources/assets/js/app-print.js') }}

  @stack('module-page-script-before')
  @yield('module-page-script')
  @stack('module-page-script-after')
@endsection
