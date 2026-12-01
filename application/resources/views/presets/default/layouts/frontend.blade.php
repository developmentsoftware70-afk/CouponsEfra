<!doctype html>
<html lang="{{ config('app.locale') }}" itemscope itemtype="http://schema.org/WebPage">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ !empty($seoContents['title']) ? $seoContents['title'] : $general->siteName(__($pageTitle)) }}</title>
    @include('includes.seo')
    @stack('seo')
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="{{ asset('assets/common/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/common/css/all.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('assets/common/css/line-awesome.min.css')}}" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/animate.min.css')}}" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/odometer.css')}}" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/glightbox.min.css')}}" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="{{asset('assets/common/css/line-awesome.min.css')}}">
        <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/animate.min.css')}}">
        <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/odometer.css')}}">
        <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/glightbox.min.css')}}">
    </noscript>
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/slick.css')}}">
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/main.css')}}">
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/custom.css')}}?v={{ @filemtime(base_path('../assets/presets/default/css/custom.css')) ?: '1.0' }}">
    @stack('style-lib')
    @stack('style')

    <link rel="stylesheet" href="{{ asset($activeTemplateTrue.'css/color.php') }}?color={{ $general->base_color }}&secondColor={{ $general->secondary_color }}">
</head>
<body>
    <div class="sidebar-overlay"></div>
    <div id="loading" style="display: none !important;">
        <div id="loading-center">
            <div id="loading-center-absolute">
                <span class="loader"></span>
            </div>
        </div>
    </div>
    @php
     $referByHomePage = session()->get('reference');
    @endphp

    @if(($referByHomePage && $referByHomePage == 2) || (!$referByHomePage && gs()->homepage == 2))
        @if(($referByHomePage && $referByHomePage == 2) || (!$referByHomePage && request()->is('/')))
            @include($activeTemplate.'components.home_two_header')
        @else 
            @include($activeTemplate.'components.header')
        @endif
    @else
        @include($activeTemplate.'components.header')
    @endif

    @if(request()->route() && request()->route()->uri != '/' && !request()->routeIs('coupon.details') && !request()->routeIs('deal.details'))
        @include($activeTemplate.'components.breadcrumb')
    @endif

    @yield('content')

    @include($activeTemplate.'components.footer')
    @include($activeTemplate.'components.cookie')
    <!-- Deal Modal (keep once) -->
    <div class="modal fade" id="dealModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="btn-wrap">
                    <button data-bs-dismiss="modal" aria-label="Close"><i class="fas fa-times"></i></button>
                </div>
                <div class="modal-body justify-content-center align-items-center p-1">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-5 mb-3">
                                <!-- Updated anchor with unique class -->
                                <a href="#" class="dealAnchor text-center" target="_blank">
                                    <div class="logo-thumb">
                                        <img class="dealImage img-fluid w-100" src="{{ asset('assets/images/general/logo.png') }}" alt="modal-image">
                                    </div>
                                </a>

                                <!-- Copy Link and Deal Button -->
                                <div class="d-flex gap-2 mt-3">
                                    <a href="#" class="btn btn--base dealAnchor copy-link-btn w-100">@lang('Copy Link')</a>
                                    <input type="text" class="dealLink visually-hidden" name="link">
                                    <a href="#" class="btn btn--base dealBtn w-100" target="_blank"><span class="buttonLabel"></span></a>
                                </div>

                                <div class="footer-item social-wrapper mt-4">
                                    <p class="mb-3">@lang('Share this deal now.')</p>
                                    <ul class="social-list">
                                        <li class="social-list__item">
                                            <a href="#" class="social-list__link share-link" target="_blank" data-social="facebook"><i class="fab fa-facebook-f"></i></a>
                                        </li>
                                        <li class="social-list__item">
                                            <a href="#" class="social-list__link share-link" target="_blank" data-social="twitter"><i class="fab fa-twitter"></i></a>
                                        </li>
                                        <li class="social-list__item">
                                            <a href="#" class="social-list__link share-link" target="_blank" data-social="linkedin"><i class="fab fa-linkedin-in"></i></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-7 mb-3 scroll_section_popup">
                                <div class="p-2">
                                    {{-- <h5 class="dealTitle mt-3"></h5> --}}
                                    <div class="dealDescription mt-2"></div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="{{asset('assets/common/js/jquery-3.7.1.min.js')}}"></script>
    <script src="{{asset('assets/common/js/bootstrap.bundle.min.js')}}"></script>

    <script src="{{asset($activeTemplateTrue.'js/odometer.min.js')}}" defer></script>
    <script src="{{asset($activeTemplateTrue.'js/jquery.appear.min.js')}}" defer></script>

    <script src="{{asset($activeTemplateTrue.'js/slick.min.js')}}"></script>
    <script src="{{asset($activeTemplateTrue.'js/wow.min.js')}}" defer></script>
    <script src="{{asset($activeTemplateTrue.'js/main.js')}}?v={{ @filemtime(base_path('../assets/presets/default/js/main.js')) ?: '1.0' }}"></script>

    @stack('script-lib')
    @stack('script')
    @include('includes.plugins')
    @include('includes.notify')
    <script>
        (function($) {
            "use strict";
            // Direct Coupon Detail Navigation for all users (Guests & Logged In)
            $(document).off('click', '.getCoupon').on('click', '.getCoupon', function(e) {
                var href = $(this).attr('href');
                if (href && href !== '#' && href.indexOf('javascript:') === -1) {
                    // Real link: let natural browser navigation take place
                    return true;
                }

                e.preventDefault();
                var slug = $(this).data('slug');
                var couponId = $(this).data('id');
                var target = slug || couponId;
                if (target) {
                    window.location.href = "{{ url('/coupon') }}/" + target;
                }
            });

            // Universal Card Click: Make entire card clickable across all coupon & deal cards
            $(document).on('click', '.vertical-coupon-card, .coupon-card, .deal-card', function(e) {
                // If the click was already on a link, button, or wishlist, let it handle directly
                if ($(e.target).closest('a, button').length) {
                    return;
                }
                var targetBtn = $(this).find('.vertical-grab-btn, .getCoupon, .getDeal, a.btn, a').first();
                if (targetBtn.length) {
                    targetBtn[0].click();
                }
            });

            // Auto reload fresh page if restored from browser back/forward cache
            window.addEventListener('pageshow', function(event) {
                if (event.persisted) {
                    window.location.reload();
                }
            });

            @auth
                try {
                    localStorage.setItem('couponsefra_auth_sync', '{{ auth()->user()->id }}_' + Date.now());
                } catch(e) {}
            @else
                try {
                    var initialAuth = localStorage.getItem('couponsefra_auth_sync');
                    // When user logs in in another tab (e.g. from Grab Deal in new tab), auto-reload this tab so header shows logged in!
                    window.addEventListener('storage', function(e) {
                        if (e.key === 'couponsefra_auth_sync' && e.newValue) {
                            window.location.reload();
                        }
                    });
                    // On tab focus, check if login occurred in the other tab
                    window.addEventListener('focus', function() {
                        var currentAuth = localStorage.getItem('couponsefra_auth_sync');
                        if (currentAuth && currentAuth !== initialAuth) {
                            window.location.reload();
                        }
                    });
                } catch(e) {}
            @endauth
            // add to wishlist
            $(document).on('click', '.addToWishList', function() {
                'use strict';
                var isLoggedIn = {{ Auth::check() ? 'true' : 'false' }};
                if (isLoggedIn) {
                    var couponId = $(this).data('id');
                    var button = $(this);
                    $.ajax({
                        url: '{{ route('user.wishlist.add') }}',
                        type: 'get',
                        data: {
                            couponId: couponId,
                        },
                        success: function(response) {
                            if (response.hasOwnProperty('message')) {
                                Toast.fire({
                                    icon: 'success',
                                    title: response.message
                                });
                                var heartIcon = button.find('i');
                                heartIcon.removeClass('far fa-heart').addClass('fas fa-heart');
                            } else {
                                Toast.fire({
                                    icon: 'warning',
                                    title: response.error
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            var errorMessage =
                            'Error occurred while adding the Coupon to wishlist.';
                            Toast.fire({
                                icon: 'error',
                                title: errorMessage
                            });
                        }
                    });
                } else {
                    var errorMessage = 'Please log in to add items to your wishlist.';
                    Toast.fire({
                        icon: 'warning',
                        title: errorMessage
                    });
                }
            });
            // end wishlist

        })(jQuery);
    </script>
    <script>
        (function($) {
            "use strict";
            // Event delegation for dynamically added content
            $(document).on('click', '.getDeal', function(e) {
                e.preventDefault();
                @auth
                    const modal = $('#dealModal');

                    const title = $(this).data('title');
                    const description = $(this).data('description');
                    let link = $(this).data('link');
                    const button_label = $(this).data('button_label');
                    const dealId = $(this).data('id');

                    var cleanUsername = '{{ str_replace(["-", " "], "", auth()->user()->username) }}';
                    var userId = '{{ auth()->user()->id }}';
                    var trackingId = cleanUsername + '_' + userId;
                    
                    if (link && link.indexOf('source=') === -1) {
                        if (link.indexOf('?') !== -1) {
                            link = link + '&source=' + trackingId;
                        } else {
                            link = link + '?source=' + trackingId;
                        }
                    }

                    modal.find('.buttonLabel').text(button_label ?? '{{ __("Grab Deal") }}');
                    modal.find('.dealDescription').html(description);
                    modal.find('.dealAnchor').attr('href', link);
                    modal.find('.dealBtn').attr('href', link);

                    modal.find('input[name=link]').val(link);
                    modal.find('.dealLink').val(link);

                    // Update share links
                    $('.share-link[data-social="facebook"]').attr('href', 'https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(link));
                    $('.share-link[data-social="twitter"]').attr('href', 'https://twitter.com/intent/tweet?url=' + encodeURIComponent(link));
                    $('.share-link[data-social="linkedin"]').attr('href', 'https://www.linkedin.com/shareArticle?url=' + encodeURIComponent(link));

                    getDealInfo(dealId);
                    modal.modal('show');
                @else
                    const guestDealId = $(this).data('id');
                    const intendedTarget = guestDealId ? ('/deal/go/' + guestDealId) : '';
                    if (typeof window.openGuestLoginModal === 'function') {
                        window.openGuestLoginModal(intendedTarget);
                    } else {
                        window.location.href = '{{ route("user.login") }}';
                    }
                @endauth
            });
            // Fix: Use delegated binding for copy link button
            $(document).on('click', '.copy-link-btn', function(e) {
                e.preventDefault();
                const link = $('.dealLink').val();

                if (!link) return alert('Link not found.');

                navigator.clipboard.writeText(link).then(function () {
                    const notification = $('.coupon-code-notification');
                    notification.length
                        ? notification.text('Link Copied').fadeIn().delay(1000).fadeOut(100)
                        : alert('Link Copied: ' + link);
                }).catch(function (err) {
                    alert('Failed to copy: ' + err);
                });
            });
            function getDealInfo(dealId) {
                $.ajax({
                    url: '{{ route('get.modal.dealInfo') }}',
                    type: 'get',
                    data: { dealId: dealId },
                    success: function(response) {
                        if (response.dealImage) {
                            $('.dealImage').attr('src', response.dealImage);
                        } else if (response.dealCatImage) {
                            $('.dealImage').attr('src', response.dealCatImage);
                        } else {
                            console.error('Deal image not found');
                        }
                    },
                    error: function(error) {
                        console.error('Error fetching deal info:', error);
                    }
                });
            }
        })(jQuery);
    </script>
    <script>
        (function ($) {
            "use strict";
            $(".langSel").on("change", function() {
                window.location.href = "{{route('home')}}/change/"+$(this).val() ;
            });

            var inputElements = $('input,select');
            $.each(inputElements, function (index, element) {
                element = $(element);
                if (!element.attr('id')) {
                    element.attr('id',element.attr('name'));
                }
                element.closest('.form-group').find('label').attr('for',element.attr('name'));
            });

            var inputElements = $('[type=text],select,textarea');
            $.each(inputElements, function (index, element) {
                element = $(element);
                if (!element.attr('id')) {
                    element.attr('id',element.attr('name'));
                }
                element.closest('.form-group').find('label').attr('for',element.attr('name'));
            });

            $.each($('input, select, textarea'), function (i, element) {

                if (element.hasAttribute('required')) {
                    $(element).closest('.form-group').find('label').addClass('required');
                }

            });

        })(jQuery);
    </script>

    @guest
    <script>
        (function($) {
            "use strict";
            // For external ad banners where cashback activation requires login
            $(document).on('click', '.single-slide-link', function(e) {
                e.preventDefault();
                var href = $(this).attr('href') || '';
                if (typeof window.openGuestLoginModal === 'function') {
                    window.openGuestLoginModal('', href && href !== '#' ? href : '');
                } else {
                    window.location.href = '{{ route("user.login") }}';
                }
                return false;
            });

            // Cross-tab auto-detection when user logs in on another tab
            var isReloading = false;
            function reloadIfLoggedIn() {
                if (isReloading) return;

                var hasSync = false;
                try {
                    hasSync = !!localStorage.getItem('couponsefra_auth_sync');
                } catch(e) {}

                var hasCookie = document.cookie.indexOf('couponsefra_logged_in=1') !== -1;

                if (hasSync || hasCookie) {
                    isReloading = true;
                    try { localStorage.removeItem('couponsefra_auth_sync'); } catch(e) {}
                    window.location.reload();
                    return;
                }

                // Verify with server endpoint when tab is focused
                fetch('{{ route("check.auth") }}', { credentials: 'same-origin' })
                    .then(function(res) { return res.json(); })
                    .then(function(data) {
                        if (data && data.logged_in) {
                            isReloading = true;
                            try { localStorage.removeItem('couponsefra_auth_sync'); } catch(e) {}
                            window.location.reload();
                        }
                    })
                    .catch(function() {});
            }

            // 1. BroadcastChannel API for instantaneous cross-tab sync
            if (typeof BroadcastChannel !== 'undefined') {
                try {
                    var authChannel = new BroadcastChannel('couponsefra_auth_channel');
                    authChannel.onmessage = function(ev) {
                        if (ev && ev.data && ev.data.type === 'LOGIN') {
                            reloadIfLoggedIn();
                        }
                    };
                } catch(e) {}
            }

            // 2. Storage event (fires instantly in other tabs on localStorage.setItem)
            window.addEventListener('storage', function(e) {
                if (e.key === 'couponsefra_auth_sync' && e.newValue) {
                    reloadIfLoggedIn();
                }
            });

            // 3. Tab visibilitychange (fires when user switches back to this tab)
            document.addEventListener('visibilitychange', function() {
                if (document.visibilityState === 'visible') {
                    reloadIfLoggedIn();
                }
            });

            // 4. Tab focus
            window.addEventListener('focus', function() {
                reloadIfLoggedIn();
            });

            // 5. Back-forward cache / pageshow
            window.addEventListener('pageshow', function(e) {
                if (e.persisted) {
                    reloadIfLoggedIn();
                }
            });
        })(jQuery);
    </script>
    @endguest

    @auth
    <script>
        (function($) {
            "use strict";

            // Signal to other open tabs that user is logged in
            try {
                localStorage.setItem('couponsefra_auth_sync', Date.now().toString());
                document.cookie = "couponsefra_logged_in=1; path=/; max-age=2592000";
                if (typeof BroadcastChannel !== 'undefined') {
                    var authBc = new BroadcastChannel('couponsefra_auth_channel');
                    authBc.postMessage({ type: 'LOGIN', timestamp: Date.now() });
                    authBc.close();
                }
            } catch(e) {}

            var currentTrackingId = '{{ str_replace(["-", " "], "", auth()->user()->username) }}_{{ auth()->user()->id }}';

            function addTrackingSource(url) {
                if (!url || typeof url !== 'string') return url;
                if (url.indexOf('javascript:') === 0 || url.indexOf('#') === 0) return url;

                try {
                    var parsed = new URL(url, window.location.origin);
                    if (parsed.hostname !== window.location.hostname && (parsed.protocol === 'http:' || parsed.protocol === 'https:')) {
                        if (parsed.searchParams.get('source') === currentTrackingId) {
                            return url;
                        }
                        parsed.searchParams.set('source', currentTrackingId);
                        return parsed.toString();
                    }
                } catch(e) {
                    if ((url.indexOf('http://') === 0 || url.indexOf('https://') === 0 || url.indexOf('//') === 0) &&
                        url.indexOf(window.location.hostname) === -1) {
                        if (/[?&]source=/.test(url)) {
                            return url.replace(/([?&]source=)[^&]*/, '$1' + currentTrackingId);
                        } else {
                            var sep = url.indexOf('?') !== -1 ? '&' : '?';
                            return url + sep + 'source=' + currentTrackingId;
                        }
                    }
                }
                return url;
            }

            // Universal interceptor for external clicks on dashboard and entire site
            $(document).on('click', 'a', function(e) {
                var href = $(this).attr('href');
                if (href && (href.indexOf('http://') === 0 || href.indexOf('https://') === 0 || href.indexOf('//') === 0)) {
                    var newHref = addTrackingSource(href);
                    if (newHref !== href) {
                        $(this).attr('href', newHref);
                    }
                }
            });
        })(jQuery);
    </script>
    @endauth

    @guest
    @if(!request()->routeIs('user.login', 'user.register'))
    {{-- Global Login Modal on Same Page (Matches Official Login Page UI) --}}
    <style>
        #globalLoginModal { z-index: 10000010 !important; }
        body.modal-open .modal-backdrop.show { z-index: 10000005 !important; }
    </style>
    <div class="modal fade" id="globalLoginModal" tabindex="-1" aria-labelledby="globalLoginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered my-4 px-2" style="max-width: 460px;">
            <div class="modal-content border-0 bg-transparent shadow-none">
                @include($activeTemplate.'components.auth_login_card', ['isModal' => true, 'idPrefix' => 'modal_'])
            </div>
        </div>
    </div>

    <script>
        (function($) {
            "use strict";

            window.openGuestLoginModal = function(relTarget, externalUrl) {
                var targetPath = relTarget || '';
                var extUrl = externalUrl || '';
                $('#modalIntendedUrl').val(targetPath);
                $('#globalLoginModal').data('external-url', extUrl);
                $('#modalLoginError').addClass('d-none').text('');

                var gBtn = $('#modalGoogleLoginBtn');
                if (gBtn.length) {
                    var baseG = gBtn.data('base-href') || gBtn.attr('href');
                    gBtn.data('base-href', baseG);
                    if (targetPath) {
                        gBtn.attr('href', baseG + (baseG.indexOf('?') !== -1 ? '&' : '?') + 'intended=' + encodeURIComponent(targetPath));
                    } else {
                        gBtn.attr('href', baseG);
                    }
                }

                var modalEl = document.getElementById('globalLoginModal');
                if (modalEl && typeof bootstrap !== 'undefined') {
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    return true;
                }
                window.location.href = '{{ route("user.login") }}';
                return false;
            };

            // Handle modal login via AJAX: keep current tab logged in on website & open brand redirect in a new tab
            $(document).on('submit', '#globalLoginModalForm', function(e) {
                e.preventDefault();
                var form = this;
                var submitBtn = $('#modalLoginSubmitBtn');
                var errorBox = $('#modalLoginError');
                var intendedTarget = ($('#modalIntendedUrl').val() || '').trim();
                var externalTarget = ($('#globalLoginModal').data('external-url') || '').trim();
                var shouldOpenNewTab = !!(intendedTarget || externalTarget);

                errorBox.addClass('d-none').text('');
                var origBtnHtml = submitBtn.html();
                submitBtn.prop('disabled', true).html('<span>@lang("Logging in...")</span>');

                // Open target tab synchronously on user submit gesture so browsers never block it
                var dealTab = null;
                if (shouldOpenNewTab) {
                    dealTab = window.open('about:blank', '_blank');
                    if (dealTab && dealTab.document) {
                        try {
                            dealTab.document.write('<!doctype html><html><head><title>Activating Cashback...</title></head><body style="font-family:sans-serif;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;color:#334155;background:#f8fafc;"><p style="font-size:16px;font-weight:600;">Verifying login &amp; opening offer...</p></body></html>');
                        } catch (err) {}
                    }
                }

                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new FormData(form),
                    credentials: 'same-origin'
                })
                .then(function(res) {
                    return res.json().catch(function() { return {}; }).then(function(data) {
                        return { ok: res.ok, status: res.status, data: data };
                    });
                })
                .then(function(result) {
                    if (result.ok && result.data && result.data.success) {
                        var finalTabUrl = result.data.has_intended ? result.data.redirect_url : externalTarget;
                        if (finalTabUrl) {
                            if (dealTab && !dealTab.closed) {
                                dealTab.location.href = finalTabUrl;
                            } else {
                                window.open(finalTabUrl, '_blank');
                            }
                        } else if (dealTab && !dealTab.closed) {
                            dealTab.close();
                        }

                        var modalEl = document.getElementById('globalLoginModal');
                        if (modalEl && typeof bootstrap !== 'undefined') {
                            bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                        }
                        setTimeout(function() {
                            window.location.reload();
                        }, 150);
                        return;
                    }

                    if (dealTab && !dealTab.closed) {
                        dealTab.close();
                    }
                    if (result.data && result.data.csrf_token) {
                        var tokenInput = form.querySelector('input[name="_token"]');
                        if (tokenInput) tokenInput.value = result.data.csrf_token;
                    }

                    var msg = (result.data && result.data.message) ? result.data.message : '@lang("Invalid credentials. Please try again.")';
                    if (result.data && result.data.errors) {
                        var firstKey = Object.keys(result.data.errors)[0];
                        if (firstKey && result.data.errors[firstKey] && result.data.errors[firstKey][0]) {
                            msg = result.data.errors[firstKey][0];
                        }
                    }
                    errorBox.removeClass('d-none').text(msg);
                    submitBtn.prop('disabled', false).html(origBtnHtml);
                })
                .catch(function() {
                    if (dealTab && !dealTab.closed) {
                        dealTab.close();
                    }
                    errorBox.removeClass('d-none').text('@lang("Connection error. Please try again.")');
                    submitBtn.prop('disabled', false).html(origBtnHtml);
                });
            });

            // Intercept Grab Deal / Store Redirect links for guests to open Login Modal on same page
            $(document).on('click', 'a[href*="/go/"], a.require-login-cta', function(e) {
                if (e.ctrlKey || e.metaKey || e.shiftKey) return;
                var href = $(this).attr('href');
                if (!href || href === '#' || href.indexOf('javascript:') === 0) return;

                try {
                    var parsed = new URL(href, window.location.origin);
                    if (parsed.origin === window.location.origin && /^\/(go|deal\/go|slider\/go)\/\d+/.test(parsed.pathname)) {
                        e.preventDefault();
                        window.openGuestLoginModal(parsed.pathname + parsed.search);
                    }
                } catch (err) {}
            });
        })(jQuery);
    </script>
    @endif
    @endguest

    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2807125110167312" crossorigin="anonymous"></script>
</body>
</html>


