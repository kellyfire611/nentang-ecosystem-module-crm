<footer id="footer">
  <div class="footer-content">
    @include('core::frontend.widgets._footer_main')
  </div>

  <!-- Section -->
  <section class="fullscreen fullscreen-no-fullheight" data-bg-parallax="images/parallax/14.jpg">
    <div class="bg-overlay" data-style="5"></div>
    <div class="shape-divider" data-style="1"></div>
    <div class="shape-divider" data-style="1" data-position="top" data-flip-vertical="true"></div>
    <div class="container">
      <div class="container-fullscreen footer-child">
        <div class="row">
          <div class="col-lg-5">
            {{-- @include(module_themable_view_path('crm', 'frontend.widgets._crm_footer_1')) --}}
          </div>
          <div class="col-lg-7">
            <div class="row">
              <div class="col-6 col-sm-6 col-md-6 col-lg-3">
                {{-- @include(module_themable_view_path('crm', 'frontend.widgets._crm_footer_2')) --}}
              </div>
              <div class="col-6 col-sm-6 col-md-6 col-lg-3">
                {{-- @include(module_themable_view_path('crm', 'frontend.widgets._crm_footer_3')) --}}
              </div>
              <div class="col-6 col-sm-6 col-md-6 col-lg-3">
                {{-- @include(module_themable_view_path('crm', 'frontend.widgets._crm_footer_4')) --}}
              </div>
              <div class="col-6 col-sm-6 col-md-6 col-lg-3">
                {{-- @include(module_themable_view_path('crm', 'frontend.widgets._crm_footer_5')) --}}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- end: Section -->


  {{-- @include(module_themable_view_path('crm', 'frontend.widgets._crm_footer_copyright')) --}}
</footer>

{{-- @include(module_themable_view_path('crm', 'frontend.widgets._crm_floating_contact')) --}}
