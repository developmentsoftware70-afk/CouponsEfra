@php 
    $dealCoupon = getContent('deal_coupon.content', true);
    $dealCouponElements = getContent('deal_coupon.element', false);
@endphp

<section class="ads-deal-section section-bg-base">
  <div class="ads-slider">
    @foreach($dealCouponElements as $item)
      @php
          $bgImage = asset('assets/images/bg/deal-bg.png');
          if (!empty($item->data_values->ads_img)) {
              $bgImage = getImage(getFilePath('adsBannerImage') . '/' . $item->data_values->ads_img);
          }
          $dealLink = appendTrackingSource($item->data_values->link ?? '#');
      @endphp

      <a href="{{ $dealLink }}" class="single-slide-link d-block text-decoration-none" target="_blank" aria-label="{{ @$item->data_values->title ?? 'Deal offer' }}">
        <div class="single-slide position-relative text-center">
          <img src="{{ $bgImage }}" alt="{{ @$item->data_values->title ?? 'Deal image' }}" class="img-fluid w-100 slide-image" loading="lazy">
        </div>
      </a>
    @endforeach
  </div>
</section>
