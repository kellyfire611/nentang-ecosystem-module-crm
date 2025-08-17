@php
  $customizerHidden = 'customizer-hide';
  $configData = Modules\Core\Helpers\ThemeHelpers::appClasses();
@endphp

@extends('crm::frontend.layouts.master')

@section('module-title', 'Trang chủ Tin tức')

@section('module-page-style')
@endsection

@section('module-content')
  <div class="app-crm">
    {{-- Intro hero START --}}
    <div class="card p-0 mb-6">
      <div class="card-body d-flex flex-column flex-md-row justify-content-between p-0 pt-6">
        <div class="app-crm-md-25 card-body py-0 pt-6 ps-12">
          <img src="{{ asset('assets/img/illustrations/bulb-' . $configData['style'] . '.png') }}"
            class="img-fluid app-crm-img-height scaleX-n1-rtl" alt="Bulb in hand"
            data-app-light-img="illustrations/bulb-light.png" data-app-dark-img="illustrations/bulb-dark.png"
            height="90" />
        </div>
        <div class="app-crm-md-50 card-body d-flex align-items-md-center flex-column text-md-center mb-6 py-6">
          <span class="card-title mb-4 lh-lg px-md-12 h4 text-heading">
            Các khách hàng.<br />
            <span class="text-primary text-nowrap">Có tại NenTang.vn</span>.
          </span>
          <p class="mb-4 px-0 px-md-2">
            Tập hợp các bài tập về Quản trị hệ thống, phân tích, thiết kế, về công nghệ...
          </p>
          {{-- <div class="d-flex align-items-center justify-content-between app-crm-md-80">
            <input type="search" placeholder="Tìm kiếm bài tập" class="form-control me-4" />
            <button type="submit" class="btn btn-primary btn-icon"><i class="ti ti-search ti-md"></i></button>
          </div> --}}
        </div>
        <div class="app-crm-md-25 d-flex align-items-end justify-content-end">
          <img src="{{ asset('assets/img/illustrations/pencil-rocket.png') }}" alt="pencil rocket" height="188"
            class="scaleX-n1-rtl" />
        </div>
      </div>
    </div>
    {{-- Intro hero END --}}

  </div>

  {{-- Fixed social share right menu --}}
  {{-- @if (is_mobile())
  @else
    @include('crm::frontend.widgets._fixed_social_share_right_menu', ['seoData' => $seoData])
  @endif --}}

  @include('core::frontend.widgets._banner_fullscreen')

  @include('crm::frontend.panels.footer')

@endsection

@section('module-page-script')
  {{-- @include('includes.partials.sharerjs-script') --}}
  {{-- @include('includes.partials.masonry-script') --}}

  <!-- vendor files -->
  {{-- <script src="{{ asset(mix('vendors/js/extensions/swiper.min.js')) }}"></script> --}}
  {{-- Page js files --}}
  {{-- <script src="{{ asset(mix('modules/crm/js/frontend/pages/index.js')) }}"></script> --}}

  <script>
    $(function() {
      // var featured_posts_Swiper = new Swiper('.swiper-featured-posts', {
      //   slidesPerView: 3,
      //   spaceBetween: 50,
      //   // centeredSlides: true,
      //   pagination: {
      //     el: '.swiper-featured-posts-pagination',
      //     clickable: true,
      //   },
      //   autoplay: {
      //     delay: 5000,
      //     disableOnInteraction: false,
      //   },
      // });

      // $('.grid').masonry({
      //   columnWidth: '.grid-sizer',
      //   // gutter: '.gutter-sizer',
      //   itemSelector: '.grid-item',
      //   percentPosition: true,
      // });
    });
  </script>
@endsection
