/*============== Main Js Start ========*/

(function ($) {
  "use strict";

  /*============== Header Hide Click On Body Js ========*/
  $('.navbar-toggler.header-button').on('click', function () {
    if ($('.body-overlay').hasClass('show')) {
      $('.body-overlay').removeClass('show');
    } else {
      $('.body-overlay').addClass('show');
    }
  });
  $('.body-overlay').on('click', function () {
    $('.header-button').trigger('click');
  });


  /* ==========================================
  *     Start Document Ready function
  ==========================================*/
  $(document).ready(function () {
    "use strict";

    if ($(".odometer").length) {
      var odo = $(".odometer");
      odo.each(function () {
        $(this).appear(function () {
          var countNumber = $(this).attr("data-count");
          $(this).html(countNumber);
        });
      });
    }

    /*================== Show Login Toggle Js ==========*/
    $('#showlogin').on('click', function () {
      $('#checkout-login').slideToggle(700);
    });

    /*================== Show Coupon Toggle Js ==========*/
    $('#showcupon').on('click', function () {
      $('#coupon-checkout').slideToggle(400);
    });

    /*========================= Slick Slider Js Start ==============*/
    $('.testimonial-slider').slick({
      slidesToShow: 3,
      slidesToScroll: 1,
      autoplaySpeed: 3000,
      speed: 400,
      autoplay: true,
      pauseOnHover: true,
      arrows: false,
      draggable: true,
      swipe: true,
      swipeToSlide: true,
      touchMove: true,
      touchThreshold: 15,
      cssEase: 'ease-out',
      prevArrow: '<button type="button" class="slick-prev"><i class="fas fa-long-arrow-alt-left"></i></button>',
      nextArrow: '<button type="button" class="slick-next"><i class="fas fa-long-arrow-alt-right"></i></button>',
      responsive: [
        {
          breakpoint: 1199,
          settings: {
            arrows: false,
            slidesToShow: 3,
            dots: false,
          }
        },
        {
          breakpoint: 991,
          settings: {
            arrows: false,
            slidesToShow: 2
          }
        },
        {
          breakpoint: 424,
          settings: {
            arrows: false,
            slidesToShow: 1
          }
        },
        {
          breakpoint: 767,
          settings: {
            arrows: false,
            slidesToShow: 1
          }
        }
      ]
    });
    // for slider section
    $('.section-slider').slick({
      slidesToShow: 3,
      slidesToScroll: 1,
      autoplaySpeed: 2500,
      speed: 350,
      autoplay: true,
      infinite: true,
      draggable: true,
      swipe: true,
      swipeToSlide: true,
      touchMove: true,
      touchThreshold: 15,
      cssEase: 'cubic-bezier(0.25, 1, 0.5, 1)',
      pauseOnHover: true,
      arrows: false,
      prevArrow: '<button type="button" class="slick-prev"><i class="fas fa-long-arrow-alt-left"></i></button>',
      nextArrow: '<button type="button" class="slick-next"><i class="fas fa-long-arrow-alt-right"></i></button>',
      responsive: [
        {
          breakpoint: 1199,
          settings: {
            arrows: false,
            slidesToShow: 3,
            dots: false,
          }
        },
        {
          breakpoint: 991,
          settings: {
            arrows: false,
            slidesToShow: 2
          }
        },
        {
          breakpoint: 424,
          settings: {
            arrows: false,
            slidesToShow: 1
          }
        },
        {
          breakpoint: 767,
          settings: {
            arrows: false,
            slidesToShow: 1
          }
        }
      ]
    });
    // for deal section (Neemans, Nilkamal, Noise Top Deals)
    $('.deal-slider').slick({
      slidesToShow: 3,
      slidesToScroll: 1,
      autoplaySpeed: 2500,
      speed: 350,
      autoplay: false,
      loop: false,
      infinite: false,
      draggable: true,
      swipe: true,
      swipeToSlide: true,
      touchMove: true,
      touchThreshold: 15,
      cssEase: 'cubic-bezier(0.25, 1, 0.5, 1)',
      pauseOnHover: true,
      arrows: true,
      prevArrow: '<button type="button" class="slick-prev" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>',
      nextArrow: '<button type="button" class="slick-next" aria-label="Next"><i class="fas fa-chevron-right"></i></button>',
      responsive: [
        {
          breakpoint: 1199,
          settings: {
            arrows: true,
            slidesToShow: 3,
            dots: false,
          }
        },
        {
          breakpoint: 991,
          settings: {
            arrows: true,
            slidesToShow: 2
          }
        },
        {
          breakpoint: 767,
          settings: {
            arrows: true,
            slidesToShow: 1.15
          }
        },
        {
          breakpoint: 424,
          settings: {
            arrows: true,
            slidesToShow: 1.15
          }
        }
      ]
    });
    $('.ads-slider').slick({
      autoplay: true,
      arrows: false,
      dots: true,
      infinite: true,
      speed: 600,
      fade: true,
      cssEase: 'linear'
    });
    // for store (smooth auto-scroll + free mouse drag left/right, no buttons)
    $('.store-slider').slick({
      slidesToShow: 5,
      slidesToScroll: 1,
      autoplaySpeed: 2500,
      speed: 350,
      autoplay: true,
      infinite: true,
      pauseOnHover: true,
      pauseOnFocus: true,
      draggable: true,
      swipe: true,
      swipeToSlide: true,
      touchMove: true,
      touchThreshold: 15,
      cssEase: 'cubic-bezier(0.25, 1, 0.5, 1)',
      dots: false,
      arrows: false,
      responsive: [
        {
          breakpoint: 1199,
          settings: {
            arrows: false,
            slidesToShow: 4,
            dots: false,
          }
        },
        {
          breakpoint: 991,
          settings: {
            arrows: false,
            slidesToShow: 3
          }
        },
        {
          breakpoint: 767,
          settings: {
            arrows: false,
            slidesToShow: 2
          }
        },
        {
          breakpoint: 424,
          settings: {
            arrows: false,
            slidesToShow: 1.2
          }
        }
      ]
    });
    // for popular coupons (smooth auto-scroll + free mouse drag left/right, no buttons)
    $('.popular-slider').slick({
      slidesToShow: 4,
      slidesToScroll: 1,
      autoplaySpeed: 3000,
      speed: 350,
      autoplay: false,
      infinite: true,
      pauseOnHover: true,
      pauseOnFocus: true,
      draggable: true,
      swipe: true,
      swipeToSlide: true,
      touchMove: true,
      touchThreshold: 15,
      cssEase: 'cubic-bezier(0.25, 1, 0.5, 1)',
      dots: false,
      arrows: false,
      responsive: [
        {
          breakpoint: 1199,
          settings: {
            arrows: false,
            slidesToShow: 4,
            dots: false,
          }
        },
        {
          breakpoint: 991,
          settings: {
            arrows: false,
            slidesToShow: 3
          }
        },
        {
          breakpoint: 767,
          settings: {
            arrows: false,
            slidesToShow: 2
          }
        },
        {
          breakpoint: 424,
          settings: {
            arrows: false,
            slidesToShow: 1.2
          }
        }
      ]
    });
    // slider main
    /*
    $('.full-width-slider').slick({
      slidesToShow: 1,
      slidesToScroll: 1,
      autoplaySpeed: 2500,
      speed: 1000,
      autoplay: true,
      infinite: true,
      fade: true, // Enable fade effect
      cssEase: 'linear', // Smooth transition
      pauseOnHover: true,
      arrows: true,
      prevArrow: '<button type="button" class="slick-prev"><i class="fas fa-long-arrow-alt-left"></i></button>',
      nextArrow: '<button type="button" class="slick-next"><i class="fas fa-long-arrow-alt-right"></i></button>',
      responsive: [
          {
              breakpoint: 1199,
              settings: { arrows: false, slidesToShow: 1 }
          },
          {
              breakpoint: 991,
              settings: { arrows: false, slidesToShow: 1 }
          },
          {
              breakpoint: 767,
              settings: { arrows: false, slidesToShow: 1 }
          }
      ]
    });
    */

    $('.full-width-slider').slick({
      slidesToShow: 1,
      slidesToScroll: 1,
      autoplaySpeed: 3000,
      speed: 500,
      autoplay: true,
      loop: true,
      draggable: true,
      swipe: true,
      touchThreshold: 15,
      cssEase: 'ease-out',
      pauseOnHover: true,
      arrows: true,
      prevArrow: '<button type="button" class="slick-prev"><i class="fas fa-long-arrow-alt-left"></i></button>',
      nextArrow: '<button type="button" class="slick-next"><i class="fas fa-long-arrow-alt-right"></i></button>',
      responsive: [
        {
          breakpoint: 1199,
          settings: { arrows: false, slidesToShow: 1 }
        },
        {
          breakpoint: 991,
          settings: { arrows: false, slidesToShow: 1 }
        },
        {
          breakpoint: 767,
          settings: { arrows: false, slidesToShow: 1 }
        }
      ]
    });

    $('.main-slider').slick({
      slidesToShow: 1,
      slidesToScroll: 1,
      autoplaySpeed: 3000,
      speed: 500,
      autoplay: true,
      loop: true,
      draggable: true,
      swipe: true,
      touchThreshold: 15,
      cssEase: 'ease-out',
      pauseOnHover: true,
      arrows: true,
      prevArrow: '<button type="button" class="slick-prev"><i class="fas fa-long-arrow-alt-left"></i></button>',
      nextArrow: '<button type="button" class="slick-next"><i class="fas fa-long-arrow-alt-right"></i></button>',
      responsive: [
        {
          breakpoint: 1199,
          settings: {
            arrows: false,
            slidesToShow: 1,
            dots: false,
          }
        },
        {
          breakpoint: 991,
          settings: {
            arrows: false,
            slidesToShow: 1
          }
        },
        {
          breakpoint: 424,
          settings: {
            arrows: false,
            slidesToShow: 1
          }
        },
        {
          breakpoint: 767,
          settings: {
            arrows: false,
            slidesToShow: 1
          }
        }
      ]
    });
    // slider coupons (manual mouse drag + arrows, no auto-scroll)
    $('.coupons-slider').slick({
      slidesToShow: 4,
      slidesToScroll: 1,
      speed: 350,
      autoplay: false,
      draggable: true,
      swipe: true,
      swipeToSlide: true,
      touchMove: true,
      touchThreshold: 15,
      cssEase: 'cubic-bezier(0.25, 1, 0.5, 1)',
      pauseOnHover: true,
      arrows: true,
      dots: true,
      prevArrow: '<button type="button" class="slick-prev"><i class="fas fa-long-arrow-alt-left"></i></button>',
      nextArrow: '<button type="button" class="slick-next"><i class="fas fa-long-arrow-alt-right"></i></button>',
      responsive: [
        {
          breakpoint: 1199,
          settings: {
            arrows: false,
            slidesToShow: 4,
            dots: true,
          }
        },
        {
          breakpoint: 991,
          settings: {
            arrows: false,
            slidesToShow: 3
          }
        },
        {
          breakpoint: 424,
          settings: {
            arrows: false,
            slidesToShow: 1
          }
        },
        {
          breakpoint: 767,
          settings: {
            arrows: false,
            slidesToShow: 2
          }
        }
      ]
    });
    /*================== Sidebar Menu Js Start =============== */
    // Sidebar Dropdown Menu Start
    $(".has-dropdown > a").on('click', function () {
      $(".sidebar-submenu").slideUp(200);
      if (
        $(this)
          .parent()
          .hasClass("active")
      ) {
        $(".has-dropdown").removeClass("active");
        $(this)
          .parent()
          .removeClass("active");
      } else {
        $(".has-dropdown").removeClass("active");
        $(this)
          .next(".sidebar-submenu")
          .slideDown(200);
        $(this)
          .parent()
          .addClass("active");
      }
    });

    /*==================== Sidebar Icon & Overlay js ===============*/
    $(".dashboard-body__bar-icon").on("click", function () {
      $(".sidebar-menu").addClass('show-sidebar');
      $(".sidebar-overlay").addClass('show');
    });
    $(".sidebar-menu__close, .sidebar-overlay").on("click", function () {
      $(".sidebar-menu").removeClass('show-sidebar');
      $(".sidebar-overlay").removeClass('show');
    });


  });
  /*==========================================
  *      End Document Ready function
  // ==========================================*/
  /*========================= Preloader Js Start =====================*/

  $(window).on("load", function () {
    $("#loading").fadeOut();
  })

  /*========================= Header Sticky Js Start ==============*/
  var headerTicking = false;
  window.addEventListener('scroll', function () {
    if (!headerTicking) {
      window.requestAnimationFrame(function () {
        var top = window.pageYOffset || document.documentElement.scrollTop;
        if (top >= 300) {
          $('.header').addClass('fixed-header');
        } else {
          $('.header').removeClass('fixed-header');
        }
        headerTicking = false;
      });
      headerTicking = true;
    }
  }, { passive: true });

  /*============================ Scroll To Top Icon Js Start =========*/
  var btn = $('.scroll-top');
  btn.on('click', function (e) {
    e.preventDefault();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  /*============================ header menu show hide =========*/
  $('.sidebar-menu-show-hide').on('click', function () {
    $('.sidebar-menu-wrapper').addClass('show');
    $(".sidebar-overlay").addClass('show');
  });

  $('.sidebar-overlay, .close-hide-show').on('click', function () {
    $('.sidebar-menu-wrapper').removeClass('show');
    $(".sidebar-overlay").removeClass('show');
  });

  /*============================ Dashboard Menu show hide =========*/
  $(".dashboard-show-hide").on("click", function () {
    $(".dashboard_profile").addClass("show");
    $(".sidebar-overlay").addClass("show");
  });

  $(".sidebar-overlay, .close-hide-show").on("click", function () {
    $(".dashboard_profile").removeClass("show");
    $(".sidebar-overlay").removeClass("show");
  });
  /*---------- 05. Scroll To Top ----------*/
  // progressAvtivation
  if ($('.scroll-top').length > 0) {
    var scrollTopbtn = document.querySelector('.scroll-top');
    var progressPath = document.querySelector('.scroll-top path');
    var pathLength = progressPath.getTotalLength();
    progressPath.style.transition = progressPath.style.WebkitTransition = 'none';
    progressPath.style.strokeDasharray = pathLength + ' ' + pathLength;
    progressPath.style.strokeDashoffset = pathLength;
    progressPath.getBoundingClientRect();
    progressPath.style.transition = progressPath.style.WebkitTransition = 'stroke-dashoffset 10ms linear';
    
    var docHeight = document.documentElement.scrollHeight - window.innerHeight;
    window.addEventListener('resize', function () {
      docHeight = document.documentElement.scrollHeight - window.innerHeight;
    }, { passive: true });

    var progressTicking = false;
    var updateProgress = function () {
      if (!progressTicking) {
        window.requestAnimationFrame(function () {
          var scroll = window.pageYOffset || document.documentElement.scrollTop;
          if (docHeight <= 0) docHeight = document.documentElement.scrollHeight - window.innerHeight;
          var progress = pathLength - (scroll * pathLength / (docHeight || 1));
          progressPath.style.strokeDashoffset = progress;
          
          if (scroll > 150) {
            scrollTopbtn.classList.add('show');
          } else {
            scrollTopbtn.classList.remove('show');
          }
          progressTicking = false;
        });
        progressTicking = true;
      }
    };
    updateProgress();
    window.addEventListener('scroll', updateProgress, { passive: true });
    
    jQuery(scrollTopbtn).on('click', function (event) {
      event.preventDefault();
      window.scrollTo({ top: 0, behavior: 'smooth' });
      return false;
    });
  }

  $(".toggle-password-change").on('click', function () {
    var targetId = $(this).data("target");
    var target = $("#" + targetId);
    var icon = $(this);
    if (target.attr("type") === "password") {
      target.attr("type", "text");
      icon.removeClass("fa-eye-slash");
      icon.addClass("fa-eye");
    } else {
      target.attr("type", "password");
      icon.removeClass("fa-eye");
      icon.addClass("fa-eye-slash");
    }
  });
  // wow js: disabled on mobile phones to ensure buttery smooth 60fps scrolling
  if (window.location.pathname === '/' || window.location.pathname === '/index') {
    new WOW({
      mobile: false,
      live: false
    }).init();
  }

  // For Categories
  $(function () {
    "use strict";

    var itemsToShow = 6;
    // Show the initial set of items
    $(".check-item").slice(0, itemsToShow).show();

    $(".show-more-button").on('click', function (e) {
      e.preventDefault();
      var hiddenItems = $(".check-item:hidden");

      if (hiddenItems.length >= 0) {
        // Show the next set of items
        hiddenItems.slice(0, 9999).slideDown();
        $(this).hide();
      }
    });
  });

  // For Stores
  $(function () {
    "use strict";

    var itemsToShow = 6;
    // Show the initial set of items
    $(".check-item-stores").slice(0, itemsToShow).show();

    $(".show-more-button-stores").on('click', function (e) {
      e.preventDefault();
      var hiddenItems = $(".check-item-stores:hidden");

      if (hiddenItems.length >= 0) {
        // Show the next set of items
        hiddenItems.slice(0, 9999).slideDown();
        $(this).hide();
      }
    });
  });



})(jQuery);




    // Enable smooth mouse drag-to-scroll on all horizontal scrollable tables
    $(document).ready(function () {
        $('.table-responsive').each(function () {
            var slider = this;
            var isDown = false;
            var startX;
            var scrollLeft;

            $(slider).on('mousedown', function (e) {
                if ($(e.target).closest('a, button, input, select, textarea').length) return;
                isDown = true;
                slider.style.cursor = 'grab';
                slider.style.userSelect = 'none';
                startX = e.pageX - slider.offsetLeft;
                scrollLeft = slider.scrollLeft;
            });

            $(slider).on('mouseleave mouseup', function () {
                isDown = false;
                slider.style.cursor = '';
                slider.style.userSelect = '';
            });

            $(slider).on('mousemove', function (e) {
                if (!isDown) return;
                e.preventDefault();
                var x = e.pageX - slider.offsetLeft;
                var walk = (x - startX) * 1.5;
                slider.scrollLeft = scrollLeft - walk;
            });
        });

        // Smart Slider Gesture Handling:
        // - Top / Bottom (vertical scroll): Untouched! Page scrolls naturally up and down.
        // - Left / Right (horizontal scroll or trackpad swipe): Slides left / right.
        var isThrottled = false;
        $('.store-slider, .popular-slider, .deal-slider, .section-slider').on('wheel', function (e) {
            var raw = e.originalEvent;
            if (!raw) return;

            var absX = Math.abs(raw.deltaX || 0);
            var absY = Math.abs(raw.deltaY || 0);

            // Only capture if user is intentionally scrolling horizontally (trackpad swipe or Shift + wheel)
            var isExplicitHorizontal = raw.shiftKey || (absX > absY && absX > 20);

            if (isExplicitHorizontal) {
                e.preventDefault();

                if (isThrottled) return;
                isThrottled = true;

                var delta = raw.shiftKey ? raw.deltaY : raw.deltaX;
                if (delta > 0) {
                    $(this).slick('slickNext');
                } else if (delta < 0) {
                    $(this).slick('slickPrev');
                }

                setTimeout(function () {
                    isThrottled = false;
                }, 300);
            }
            // Vertical scroll (absY >= absX) is completely free to scroll the page top or bottom!
        });
    });
