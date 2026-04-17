<?php

$title = get_post_meta(get_the_ID(), '_yoast_wpseo_title', true);
 if(empty($title)) {
 $title = get_post_meta(get_the_ID(), 'rank_math_title', true);
 }
 $meta_description = get_post_meta(get_the_ID(), '_yoast_wpseo_metadesc', true);
 if(empty($meta_description)) {
 $meta_description = get_post_meta(get_the_ID(), 'rank_math_description', true);
 }

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title><?php echo $title ?></title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="description" content="<?php echo esc_attr($meta_description); ?>">
  <link rel="canonical" href="<?php echo esc_url( ( is_ssl() ? 'https://' : 'http://' ) . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] ); ?>" />
  <!-- <link rel="icon" href="https://cargoconvoy.co/wp-content/uploads/2025/08/favicon_16x16.png" type="image/png"> -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="google-site-verification" content="U2T-4nyyDRAdWkaoyBzBR-ifaCu0txxl_0gCTTXbf9E" />
  <link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/scss/sections/banner.css">
  <link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/scss/sections/blog.css">
  <link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/scss/sections/content.css">
  <link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/scss/sections/footer.css">
  <link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/scss/sections/navbar.css">
  <link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/scss/sections/responsive.css">
  <link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/scss/sections/search.css">
  <link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/scss/sections/section-title.css">
  <link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/scss/sections/sectionbg.css">
  <link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/scss/sections/service.css">
  <link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/scss/sections/widgets.css">
  <link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/scss/global/global.css">
  <link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/scss/global/animate.css">
  <link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/scss/global/common.css">
  <link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/scss/global/mixins.css">
  <link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/scss/global/variables.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.css" />
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick-theme.css" />
  <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/jquery/dist/jquery.min.js"></script>
  <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.min.js"></script>
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-FLYLY52CKR"></script>
  <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
      dataLayer.push(arguments);
    }
    gtag('js', new Date());

    gtag('config', 'G-FLYLY52CKR');
  </script>
</head>
<style>
  #liveSearchResults {
    display: none;
    /* hidden by default */
    background: #fff;
    border: 1px solid #ddd;
    margin-top: 5px;
    padding: 10px;
    max-height: 200px;
    overflow-y: auto;
    position: absolute;
    width: 100%;
    z-index: 1000;
  }


  #liveSearchResults ul {
    list-style: none;
    margin: 0;
    padding: 0;
  }

  #liveSearchResults li {
    padding: 8px;
    border-bottom: 1px solid #eee;
  }

  #liveSearchResults li a {
    text-decoration: none;
    color: #333;
    display: block;
  }

  .breadcrumb-area-new {
    position: relative;
    padding: 120px 0;
    background-size: cover;
    background-position: center;
}

.breadcrumb-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, rgba(0,0,0,0.75), rgba(0,0,0,0.4));
}

.breadcrumb-content {
    position: relative;
    z-index: 2;
}

.breadcrumb-title {
    font-size: 42px;
    font-weight: 700;
    color: #fff;
    margin-bottom: 15px;
    line-height: 1.3;
}

.breadcrumb-list {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 8px 16px;
    background: rgba(255,255,255,0.15);
    border-radius: 30px;
    list-style: none;
    margin: 0;
}

.breadcrumb-list li {
    font-size: 14px;
    color: #fff;
}

.breadcrumb-list li a {
    color: #ffd200;
    text-decoration: none;
}

.breadcrumb-list li::after {
    content: "›";
    margin-left: 10px;
    color: #fff;
}

.breadcrumb-list li:last-child::after {
    display: none;
}

/* 📱 Mobile */
@media (max-width: 767px) {
    .breadcrumb-area-new {
        padding: 70px 0;
    }

    .breadcrumb-title {
        font-size: 24px;
    }

    .breadcrumb-list {
        flex-wrap: wrap;
        justify-content: center;
    }
}

</style>
<body>

  <header class="navbar-area">
    <div class="navbar-top">
      <a class="main-logo" href="<?php echo site_url('/'); ?>">
        <div class="logo d-none d-xl-block">
          <img src="<?php echo get_template_directory_uri(); ?>/img/logo.png" alt="Cargo Caonvyo" />
        </div>
      </a>
      <div class="nav-phone-wrap">
        <a href="tel:+1 (267) 513-0604" class="text-white"><i class="fa fa-phone-alt"></i> +1 (267) 513-0604</a>
      </div>
      <div class="container p-lg-0">
        <div class="row">
          <div class="col-lg-10 col-md-9 text-md-start text-center">
            <ul class="topbar-left">
              <li style="text-transform: uppercase;">
                <svg width="12" height="17" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M6 0C7.0625 0 8.0625 0.28125 9 0.8125C9.90625 1.375 10.625 2.09375 11.1875 3C11.7188 3.9375 12 4.9375 12 6C12 6.625 11.9062 7.15625 11.7812 7.625C11.625 8.125 11.3438 8.71875 10.9375 9.4375C10.625 9.9375 10.0312 10.9375 9.125 12.375L7.28125 15.2812C7.09375 15.5938 6.8125 15.8125 6.5 15.9375C6.15625 16.0625 5.8125 16.0625 5.5 15.9375C5.15625 15.8125 4.90625 15.5938 4.71875 15.2812L2.875 12.375C1.9375 10.9375 1.34375 9.96875 1.0625 9.46875C0.625 8.71875 0.34375 8.125 0.21875 7.625C0.0625 7.15625 0 6.625 0 6C0 4.9375 0.25 3.9375 0.8125 3C1.34375 2.09375 2.0625 1.375 3 0.8125C3.90625 0.28125 4.90625 0 6 0ZM6 14.5L7.96875 11.375C8.78125 10.0625 9.34375 9.15625 9.625 8.71875C9.96875 8.09375 10.1875 7.625 10.3125 7.25C10.4375 6.90625 10.5 6.5 10.5 6C10.5 5.1875 10.2812 4.4375 9.875 3.75C9.46875 3.0625 8.9375 2.53125 8.25 2.125C7.5625 1.71875 6.8125 1.5 6 1.5C5.1875 1.5 4.4375 1.71875 3.75 2.125C3.0625 2.53125 2.5 3.0625 2.09375 3.75C1.6875 4.4375 1.5 5.1875 1.5 6C1.5 6.5 1.53125 6.90625 1.65625 7.28125C1.78125 7.65625 2.03125 8.125 2.40625 8.75C2.65625 9.1875 3.1875 10.0938 4.03125 11.4062C4.8125 12.6562 5.46875 13.6875 6 14.5ZM3.5 6C3.5 6.6875 3.71875 7.28125 4.21875 7.78125C4.71875 8.28125 5.3125 8.5 6 8.5C6.6875 8.5 7.25 8.28125 7.75 7.78125C8.25 7.28125 8.5 6.6875 8.5 6C8.5 5.3125 8.25 4.75 7.75 4.25C7.25 3.75 6.6875 3.5 6 3.5C5.3125 3.5 4.71875 3.75 4.21875 4.25C3.71875 4.75 3.5 5.3125 3.5 6Z"
                    fill="#a6ce3a" />
                </svg>
                Mailing Address: 7119 Pennsylvania Ave, Upper Darby, PA-19082
              </li>
              <li style="text-transform: uppercase;">
                <svg width="12" height="17" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M6 0C7.0625 0 8.0625 0.28125 9 0.8125C9.90625 1.375 10.625 2.09375 11.1875 3C11.7188 3.9375 12 4.9375 12 6C12 6.625 11.9062 7.15625 11.7812 7.625C11.625 8.125 11.3438 8.71875 10.9375 9.4375C10.625 9.9375 10.0312 10.9375 9.125 12.375L7.28125 15.2812C7.09375 15.5938 6.8125 15.8125 6.5 15.9375C6.15625 16.0625 5.8125 16.0625 5.5 15.9375C5.15625 15.8125 4.90625 15.5938 4.71875 15.2812L2.875 12.375C1.9375 10.9375 1.34375 9.96875 1.0625 9.46875C0.625 8.71875 0.34375 8.125 0.21875 7.625C0.0625 7.15625 0 6.625 0 6C0 4.9375 0.25 3.9375 0.8125 3C1.34375 2.09375 2.0625 1.375 3 0.8125C3.90625 0.28125 4.90625 0 6 0ZM6 14.5L7.96875 11.375C8.78125 10.0625 9.34375 9.15625 9.625 8.71875C9.96875 8.09375 10.1875 7.625 10.3125 7.25C10.4375 6.90625 10.5 6.5 10.5 6C10.5 5.1875 10.2812 4.4375 9.875 3.75C9.46875 3.0625 8.9375 2.53125 8.25 2.125C7.5625 1.71875 6.8125 1.5 6 1.5C5.1875 1.5 4.4375 1.71875 3.75 2.125C3.0625 2.53125 2.5 3.0625 2.09375 3.75C1.6875 4.4375 1.5 5.1875 1.5 6C1.5 6.5 1.53125 6.90625 1.65625 7.28125C1.78125 7.65625 2.03125 8.125 2.40625 8.75C2.65625 9.1875 3.1875 10.0938 4.03125 11.4062C4.8125 12.6562 5.46875 13.6875 6 14.5ZM3.5 6C3.5 6.6875 3.71875 7.28125 4.21875 7.78125C4.71875 8.28125 5.3125 8.5 6 8.5C6.6875 8.5 7.25 8.28125 7.75 7.78125C8.25 7.28125 8.5 6.6875 8.5 6C8.5 5.3125 8.25 4.75 7.75 4.25C7.25 3.75 6.6875 3.5 6 3.5C5.3125 3.5 4.71875 3.75 4.21875 4.25C3.71875 4.75 3.5 5.3125 3.5 6Z"
                    fill="#a6ce3a" />
                </svg>
                Physical Address: ROSEMONT BUSINESS CAMPUS - 919 CONESTOGA ROAD BLDG. <br>3 SUITE 215 BRYN MAWR, PA 19010
              </li>
              
              <li style="text-transform: uppercase;">
                <i class="fa fa-clock-o"></i> Mon - Fri: 8 am - 5 pm, Saturday, Sunday: CLOSED
              </li>
            </ul>
          </div>
          <div class="col-lg-2 col-md-3">
            <ul class="topbar-right social-area text-md-end text-center">
              <li>
                <a href="https://www.linkedin.com/company/cargo-convoy-inc"><i class="fa fa-linkedin"></i></a>
              </li>
              <li>
                <a href="https://www.instagram.com/cargoconvoy/"><i class="fa fa-instagram"></i></a>
              </li>
              <li>
                <a href="https://www.facebook.com/cargoconvoy/"><i class="fa fa-facebook"></i></a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <nav class="navbar navbar-area-1 navbar-expand-lg">
      <div class="container nav-container">
        <button class="menu toggle-btn d-block d-lg-none" type="button" data-toggle="collapse"
          data-target=".navbar-collapse">
          <span class="icon-left"></span>
          <span class="icon-right"></span>
        </button>
        <a class="logo" href="<?php echo site_url('/'); ?>">
          <img src="<?php echo get_template_directory_uri(); ?>/img/logo-2.png" alt="Cargo Caonvyo" />
        </a>

        <div class="collapse navbar-collapse">
          <ul class="navbar-nav menu-open">
            <li><a href="<?php echo site_url('/'); ?>">Home</a></li>
            <!-- <li class="menu-item-has-children">
              <a href="<?php echo site_url('/about'); ?>">About Us</a>
              <ul class="sub-menu">
                <li><a href="<?php echo site_url('/about'); ?>">About Us</a></li>
                <li><a href="<?php echo site_url('/why-choose-us'); ?>">Why Choose Us</a></li>
                <li><a href="<?php echo site_url('our-team/'); ?>">Our Team</a></li>
              </ul>
            </li> -->
            <li><a href="<?php echo site_url('/about'); ?>">About Us</a></li>
            <li><a href="<?php echo site_url('/why-choose-us'); ?>">Why Choose Us</a></li>
            <li><a href="<?php echo site_url('our-team/'); ?>">Our Team</a></li>

            <li class="menu-item-has-children">
              <a href="<?php echo site_url('/services'); ?>">Services</a>
              <ul class="sub-menu">
                <li><a href="<?php echo site_url('/otr'); ?>">OTR</a></li>
                <li><a href="<?php echo site_url('/intermodal'); ?>">Intermodal</a></li>
                <li><a href="<?php echo site_url('/drayage'); ?>">Drayage</a></li>
              </ul>
            </li>

            <li class="menu-item-has-children">
              <a href="<?php echo site_url('/industries'); ?>">Industries</a>
              <ul class="sub-menu">
                <li><a href="<?php echo site_url('/agricultural-shipping-products-logistics-services'); ?>">Agri Services</a></li>
                <li><a href="<?php echo site_url('/pharmaceutical-shipping-products-logistics-services'); ?>">Pharmaceutical Services</a></li>
                <li><a href="<?php echo site_url('/car-parts-shipping-automotive-logistics-services'); ?>">Car Parts Shipping & Automotive Logistics Services</a></li>
                <li><a href="<?php echo site_url('/mining-and-mineral-shipping-industries')?>">Mining and Mineral Shipping Services</a></li>
              </ul>
            </li>

            <li><a href="<?php echo site_url('/blog/'); ?>">Blogs</a></li>
            <li><a href="<?php echo site_url('/contact'); ?>">Contact Us</a></li>
          </ul>
        </div>
        <div class="nav-right-part nav-right-part-desktop">
          <span class="search-bar-btn cursor-pointer ps-5" id="searchIcon">
            <i class="fa fa-search"></i>
          </span>
        </div>
        <div class="nav-right-part nav-right-part-mobile">
          <a style="padding:4px 9px;" data-toggle="modal" data-target="#quote" class="btn btn-base"> Get A Quote</a>
        </div>
      </div>
    </nav>
  </header>
  <div class="modal" id="quote">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title col-md-11"><b>Get A Quote</b></h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <form method="post" action="<?php echo esc_url($_SERVER['REQUEST_URI']); ?>">
            <div class="form-group mb-2">
              <label class="form-label" for="name">Name:</label>
              <input type="text" class="form-control" id="name" placeholder="Enter full name" name="user_name" />
            </div>
            <div class="form-group mb-2">
              <label class="form-label" for="email">Email:</label>
              <input type="email" class="form-control" id="email" placeholder="Enter email" name="user_email" />
            </div>
            <div class="form-group mb-2">
              <label class="form-label" for="phone">Phone:</label>
              <input type="number" class="form-control" id="phone" placeholder="Enter phone number" name="user_phone" />
            </div>
            <div class="form-group mb-2">
              <label class="form-label" for="message">Message:</label>
              <textarea class="form-control" placeholder="Enter message" rows="3" id="message"
                name="message"></textarea>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn"
                style="border-radius: 30px; padding: 2px 25px; color: #fff; margin-left: 28px; background: #a6ce3a;">Submit</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <div class="search-overlay" id="searchOverlay" style="display: none;">
    <div class="search-container">
      <input type="text" id="liveSearchInput" placeholder="Search....." class="search-input" autocomplete="off" />
      <button class="search-btn">
        <i class="fa fa-search"></i>
      </button>

    </div>
    <div id="liveSearchResults"></div>
  </div>
  <button id="scrollToTopBtn" class="btn scroll-to-top "><i class="fa fa-arrow-up"></i></button>
<script>
    document.addEventListener("DOMContentLoaded", () => {
      const searchIcon = document.getElementById("searchIcon");
      const searchOverlay = document.getElementById("searchOverlay");

      // Toggle search overlay visibility
      searchIcon.addEventListener("click", () => {
        searchOverlay.style.display =
          searchOverlay.style.display === "none" ? "flex" : "none";
      });

      // Close the overlay when clicking outside the search box
      searchOverlay.addEventListener("click", (e) => {
        if (e.target === searchOverlay) {
          searchOverlay.style.display = "none";
        }
      });
    });
</script>
<script>
    window.onscroll = function () {
      stickyNavbar()
    };

    var navbar = document.querySelector('.navbar-area');
    var sticky = navbar.offsetTop;

    function stickyNavbar() {
      if (window.pageYOffset > sticky) {
        navbar.classList.add("is-sticky");
      } else {
        navbar.classList.remove("is-sticky");
      }
    }
</script>
<script>
    document.getElementById('scrollToTopBtn').addEventListener('click', function () {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });
    window.onscroll = function () {
      if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
        document.getElementById('scrollToTopBtn').style.display = "block";
      } else {
        document.getElementById('scrollToTopBtn').style.display = "none";
      }
    };
</script>

<script>
    $(document).ready(function () {
      $('.counter').each(function () {
        var $this = $(this),
        countTo = $this.attr('data-count');
        $({
          countNum: $this.text()
        }).animate({
          countNum: countTo
        }, {
          duration: 2000,
          easing: 'linear',
          step: function () {
            $this.text(Math.floor(this.countNum));
          },
          complete: function () {
            $this.text(this.countNum);
          }
        });
      });
    });
</script>
<script>
    document.getElementById("liveSearchInput").addEventListener("keyup", function () {
      let query = this.value;

      if (query.length < 2) {
        document.getElementById("liveSearchResults").innerHTML = "";
        return;
      }

      fetch("<?php echo admin_url('admin-ajax.php'); ?>?action=live_search&keyword=" + query)
        .then(response => response.text())
        .then(data => {
          document.getElementById("liveSearchResults").innerHTML = data;
        });
    });
</script>
<script>
    const resultsBox = document.getElementById("liveSearchResults");
    const searchInput = document.getElementById("liveSearchInput");

    searchInput.addEventListener("keyup", function () {
      let query = this.value.trim();

      if (query.length < 2) {
        resultsBox.style.display = "none"; // hide when no input
        resultsBox.innerHTML = "";
        return;
      }

      fetch("<?php echo admin_url('admin-ajax.php'); ?>?action=live_search&keyword=" + query)
        .then(response => response.text())
        .then(data => {
          if (data.trim() !== "" && !data.includes("No results")) {
            resultsBox.style.display = "block";
            resultsBox.innerHTML = data;
          } else {
            resultsBox.style.display = "none"; // hide when no result
            resultsBox.innerHTML = "";
          }
        });
    });
</script>
<style>
  @media (max-width: 767px) {
      .nav-right-part {
          display: none;
          margin-bottom: 10px;
          align-items: center;
      }
  }
</style>