@php
    $cashbackCoupon = getContent('cashback_coupons.content', true);
    $cashbackCouponsData = \Illuminate\Support\Facades\Cache::remember('home_cashback_coupons_16', 600, function() {
        return App\Models\Coupon::with(['category', 'store', 'wishlists'])
            ->where('status', 1)
            ->where('is_cashback', 1)
            ->latest()
            ->limit(16)
            ->get();
    });
@endphp

<section class="exclusive-section py-20 bg-white">
    <div class="container-fluid container-custom">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-content">
                    <div class="title-wrap d-flex justify-content-between align-items-center">
                        <h2 class="section-title mb-0 wow animate__animated animate__fadeInUp" data-wow-delay="0.2s">
                            {{ __($cashbackCoupon->data_values->heading) }}
                        </h2>
                        <a href="{{ route('cashback.coupons') }}" class="pop-brands-view-all">
                            @lang('View All') <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="slider-wrapper">
                    <div class="popular-slider">
                        @php
                            $ckTheme = [
                                ['bg' => 'linear-gradient(135deg, #ff9900, #ff5500)', 'btn' => '#0053c8', 'badge' => '#ffd700'],
                                ['bg' => 'linear-gradient(135deg, #2874f0, #0053c8)', 'btn' => '#0053c8', 'badge' => '#ffd700'],
                                ['bg' => 'linear-gradient(135deg, #c74c10, #802802)', 'btn' => '#0053c8', 'badge' => '#ffd700'],
                                ['bg' => 'linear-gradient(135deg, #00c6ff, #0072ff)', 'btn' => '#0053c8', 'badge' => '#ffd700'],
                                ['bg' => 'linear-gradient(135deg, #f093fb, #f5576c)', 'btn' => '#0053c8', 'badge' => '#ffd700']
                            ];
                        @endphp
                        @foreach ($cashbackCouponsData as $index => $item)
                                                                        @php
                            $theme = $ckTheme[1];
                        @endphp
                        <div class="slick-slide-inner">
                            <a href="{{ route('coupon.details', $item->slug ?? $item->id) }}" class="getCoupon ck-style-card-link"
                                data-id="{{ $item->id }}" data-slug="{{ $item->slug }}">
                                @if(isset($item->is_background) && $item->is_background == 0 && $item->image)
                                    <div class="ck-style-card ck-banner-only-card wow animate__animated animate__fadeInUp" data-wow-delay="{{ 0.2 + ($index * 0.1) }}s">
                                        <img src="{{ getImage(getFilePath('coupon') . '/' . @$item->image) }}" alt="{{ __($item->title) }}" class="ck-banner-only-img" loading="lazy">
                                        <button class="addToWishList" data-id="{{ $item->id }}" aria-label="@lang('Add to Wishlist')" style="position:absolute; top:12px; right:12px; background:rgba(0,0,0,0.4); color:#fff; border:none; border-radius:50%; width:30px; height:30px; z-index:5;">
                                            @if (auth()->check() && $item->wishlists->count() > 0)
                                                <i class="fas fa-heart text-danger"></i>
                                            @else
                                                <i class="far fa-heart"></i>
                                            @endif
                                        </button>
                                        <span class="flash-banner-grab-deal-btn">
                                            @lang('Grab Deal')
                                        </span>
                                    </div>
                                @else
                                    <div class="ck-style-card wow animate__animated animate__fadeInUp" data-wow-delay="{{ 0.2 + ($index * 0.1) }}s" style="background: {{ $theme['bg'] }};">
                                        <div class="ck-card-left">
                                            <h3 class="ck-title">{{ __($item->title) }}</h3>
                                            @php
                                                $rawDesc = strip_tags(html_entity_decode((string)$item->description));
                                                $cleanDesc = preg_replace('/\bhttps?:\/\/\S+/i', '', $rawDesc);
                                                $cleanDesc = preg_replace('/(?:\bbrief\b|\bpayment terms\b|\bterms\b|\btarget\b|\bnet \d+\b|\bcookie\b|\bgeo\b|\bpan india\b|\blp:).*/i', '', $cleanDesc);
                                                $cleanDesc = trim(preg_replace('/\s+/', ' ', $cleanDesc));
                                                if (strlen($cleanDesc) < 10) {
                                                    $cleanDesc = @$item->store ? "Verified offers & deals on " . $item->store->name : "Exclusive limited time deal";
                                                }
                                                $cleanDesc = Str::limit($cleanDesc, 45);
                                            @endphp
                                            <p class="ck-subtitle">{{ $cleanDesc }}</p>
                                            <div class="ck-btn-wrap">
                                                <span class="ck-btn">
                                                    @lang('Grab Deal')
                                                </span>
                                            </div>
                                        </div>
                                        <div class="ck-card-right">
                                            <button class="addToWishList" data-id="{{ $item->id }}" aria-label="@lang('Add to Wishlist')" style="position:absolute; top:20px; left:0; background:rgba(255,255,255,0.2); color:#fff; border:none; border-radius:50%; width:30px; height:30px; z-index:5;">
                                                @if (auth()->check() && $item->wishlists->count() > 0)
                                                    <i class="fas fa-heart"></i>
                                                @else
                                                    <i class="far fa-heart"></i>
                                                @endif
                                            </button>
                                            <div class="ck-badge" style="background: {{ $theme['badge'] }}; color: #000;">
                                                @if($item->is_cashback == 1)
                                                    {{ $item->cashback_amount }}@lang('% Cash Back')
                                                @else 
                                                    @lang('New')
                                                @endif
                                            </div>
                                            <div class="ck-image-wrap">
                                                @if($item->image)
                                                <img src="{{ getImage(getFilePath('coupon') . '/' . @$item->image) }}" alt="@lang('Coupon Image')" loading="lazy">
                                                @elseif($item->store && $item->store->image)
                                                <img src="{{ getImage(getFilePath('store') . '/' . @$item->store->image) }}" alt="" loading="lazy">
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



