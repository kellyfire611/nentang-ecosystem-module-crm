<div class="social-share-container from-right">
  <div class="social-share-wrapper">
    <h2 class="social-share-title">Menu Tiện ích</h2>
    <ul class="social-share-menu">
      <div class="social-share-list-item">
        <a href="{{ env('APP_URL') }}/edu" class="home fa fa-home">
          <span>Trang chủ</span>
        </a>
      </div>

      @if(isset($seoData['facebook']) && !empty($seoData['facebook']))     
        <?php $facebook = $seoData['facebook']; ?>
        @if(isset($facebook['opengraph']) && !empty($facebook['opengraph']))
          <?php $shareUrl = $facebook['opengraph']['og:url']; ?>
          <div class="social-share-list-item">
            <a href="#" data-sharer="facebook" data-hashtag="nentangbaitap" data-url="{{ $shareUrl }}" class="facebook fab fa-facebook">
              <span>Chia sẻ Facebook</span>
            </a>
          </div>
        @endif      
      @endif

      <div class="social-share-list-item">
        <a href="{{ env('APP_URL') }}/lien-he" class="contact fas fa-phone-square">
          <span>Liên hệ</span>
        </a>
      </div>
      <div class="social-share-list-item">
        <a href="https://zalo.me/0915659223" class="help far fa-question-circle">
          <span>Hỏi đáp/Chat trợ giúp</span>
        </a>
      </div>
    </ul>
  </div>
</div>