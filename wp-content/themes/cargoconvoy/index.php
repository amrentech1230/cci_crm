<?php
/**

 * Template Name: HOME
 */
include('component/header.php');
?>
<!-- Slick CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css">

<!-- jQuery (required) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Slick JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>

<div id="demo" class="carousel slide banner-area banner-area-1" data-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
      <div class="item" style="background: url('<?php echo get_template_directory_uri(); ?>/img/banner/1.png');">
          <div class="container">
            <div class="row">
              <div class="col-lg-7 col-md-8">
                <div class="banner-inner style-white">
                  <h1 class="title">YOUR RELIABLE FREIGHT BROKERAGE COMPANY IN PENNSYLVANIA, USA</h1>
                  <p class="content">
                    Delivering your cargo on time, with excellence in service and customer satisfaction.
                  </p>
                  <div class="btn-wrap">
                    <a class="btn btn-base" href="<?php echo site_url('/services'); ?>">Explore The Services</a>
                    <a class="btn btn-white" href="<?php echo site_url('/contact'); ?>">Contact Us</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="carousel-item">
        <div class="item" style="background: url('<?php echo get_template_directory_uri(); ?>/img/banner/2.png');">
          <div class="container">
            <div class="row">
              <div class="col-lg-7 col-md-8">
                <div class="banner-inner style-white">
                  <h1 class="title">Comprehensive Logistics Solutions You Can Rely On.</h1>
                  <p class="content">
                    From road freight, rail freight, ocean freight, to airport shipment, we offer secure shipping services through ensuring all your needs regarding the supply chain.
                  </p>
                  <div class="btn-wrap">
                    <a class="btn btn-base" href="<?php echo site_url('/services'); ?>">Explore The Services</a>
                    <a class="btn btn-white" href="<?php echo site_url('/contact'); ?>">Contact Us</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Left and right controls -->
    <a class="carousel-control-prev slick-slider" href="#demo" data-slide="prev">
     <i class="fa fa-arrow-left"></i>
    </a>
    <a class="carousel-control-next slick-slider" href="#demo" data-slide="next">
    <i class="fa fa-arrow-right"></i>
    </a>
</div>

<div class="container">
  <div class="feature-area mb-40">
    <div class="row">
      <div class="col-lg-2">
        <div class="section-title mb-0">
          <h4 class="subtitle mt-3" style="padding: 6px 8px; line-height: 2; font-size: 14px; height: unset;">WHY CHOOSE US</h4>
        </div>
      </div>
      <div class="col-lg-8 align-self-center">
        <div class="section-title">
          <p class="content left-line">
            We are trusted due to our broad industry experience and track record of delivering logistics management solutions that guarantee each shipment's dependability, transparency, and efficiency.
          </p>
        </div>
      </div>
    </div>
    <div class="slider">
      <div class="item">
        <div class="feature-wrap bg-sky">
          <div class="icon">
            <img src="<?php echo get_template_directory_uri(); ?>/img/icon/4.png" alt="Cargo Convoy" />
          </div>
          <h5><b>SAFE DELIVERY</b></h5>
          <p>
            Cargo Convoy makes sure that shipments are delivered on schedule and safely. We provide safe handling and a smooth delivery process from beginning to end by selecting the most appropriate mode of transportation for your item.
          </p>
        </div>
      </div>
      <div class="item">
        <div class="feature-wrap bg-sky">
          <div class="icon">
            <img src="<?php echo get_template_directory_uri(); ?>/img/icon/3.png" alt="Cargo Convoy" />
          </div>
          <h5><b>EXPERIENCED WORKFORCE</b></h5>
          <p>
            The members of our Freight brokerage team are highly qualified experts with years of supply chain management experience. From strategy to implementation, we prioritize delivering outstanding service and reliable outcomes.
          </p>
        </div>
      </div>
      <div class="item">
        <div class="feature-wrap bg-sky">
          <div class="icon">
            <img src="<?php echo get_template_directory_uri(); ?>/img/icon/3.png" alt="Cargo Convoy" />
          </div>
          <h5><b>QUALITY SERVICES</b></h5>
          <p>
          We provide customized 3PL logistics solutions made to satisfy each client's particular needs. With meticulous attention to detail and a dedication to quality, we guarantee that every delivery goes above and beyond expectations.
          </p>
        </div>
      </div>
      <div class="item">
        <div class="feature-wrap bg-sky">
          <div class="icon">
            <img src="<?php echo get_template_directory_uri(); ?>/img/icon/3.png" alt="Cargo Convoy" />
          </div>
          <h5><b>RELIABILITY</b></h5>
          <p>
          Reliability is our top priority as a reputable logistics firm in Pennsylvania. Our clients can rely on us for reliable and consistent logistics solutions because of our on-time performance, real-time tracking and committed assistance.
          </p>
        </div>
      </div>
    </div>
  </div>
</div>


  <div class="about-area pd-bottom-80">
    <div class="container">
      <div class="about-area-inner">
        <div class="row">
          <div class="col-lg-6">
            <div class="about-thumb-wrap">
              <img
                class="img-1"
                src="<?php echo get_template_directory_uri(); ?>/img/about/shape.png"
                alt="Cargo Convoy"
              />
              <img
                class="img-2"
                src="<?php echo get_template_directory_uri(); ?>/img/about/1.png"
                alt="Cargo Convoy"
              />
              <img
                class="img-3"
                src="<?php echo get_template_directory_uri(); ?>/img/about/2.png"
                alt="Cargo Convoy"
              />
              <div class="exprience-wrap">
                <img src="<?php echo get_template_directory_uri(); ?>/img/about/shape-3.png" alt="Cargo Convoy" />
                <div class="details">
                  <h1>Years</h1>
                  <p>OF EXPERIENCE</p>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-6 align-self-center">
            <div class="about-inner-wrap">
              <div class="section-title mb-0">
                <h4 class="subtitle">ABOUT US</h4>
                <h2 class="title">
                  CARGO CONVOY - YOUR PARTNER FOR TOP-NOTCH 3PL LOGISTICS SOLUTIONS
                </h2>
                <p class="content left-line">
                  Our mission at Cargo Convoy is to deliver smooth logistics services throughout Pennsylvania while making sure each shipment lives up to your expectations.
                </p>
                <div class="row">
                  <div class="col-xl-12 col-lg-12 col-md-12">
                    <ul class="list-inner-wrap mb-mb-0 mb-3 mb-lg-3 mb-xl-0">
                      <li>
                        <img src="<?php echo get_template_directory_uri(); ?>/img/icon/check.png" alt="Cargo Convoy" />
                        Deep expertise in warehousing, OTR, intermodal & drayage operations
                      </li>
                      <li>
                        <img src="<?php echo get_template_directory_uri(); ?>/img/icon/check.png" alt="Cargo Convoy" />
                        Committed to transparent tracking and on-schedule delivery
                      </li>
                      <li>
                        <img src="<?php echo get_template_directory_uri(); ?>/img/icon/check.png" alt="Cargo Convoy" />
                        Responsive customer service, every step of the way
                      </li>
                      <li>
                        <img src="<?php echo get_template_directory_uri(); ?>/img/icon/check.png" alt="Cargo Convoy" />
                        Custom distribution and transportation plans designed for your business
                      </li>
                    </ul>
                  </div>
                </div>
                <div class="btn-wrap">
                  <a class="btn btn-base" href="/about">
                    ABOUT MORE
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

<div class="service-area pt-5 pb-5" style="background:#f8f9fc;">
  <div class="container">
    <div class="row justify-content-center mb-4">
      <div class="col-lg-7">
        <div class="section-title text-center">
          <h4 class="subtitle">SERVICES</h4>
          <h2 class="title">What We Offer</h2>
          <p>
            Comprehensive logistics solutions designed for speed, safety, and reliability across the United States.
          </p>
        </div>
      </div>
    </div>

    <div class="row g-4">
      <!-- Service Card -->
      <div class="col-lg-4 col-md-6">
        <div class="service-card">
          <div class="service-img">
            <img src="<?php echo get_template_directory_uri(); ?>/img/service/1.png" alt="OTR Services">
         
          </div>
          <div class="service-content">
            <h5>OTR Services</h5>
            <p>
              Reliable over-the-road transportation ensuring safe and timely delivery across the US.
            </p>
            <a href="<?php echo site_url('/otr'); ?>" class="service-btn">
              Read More →
            </a>
          </div>
        </div>
      </div>

      <!-- Service Card -->
      <div class="col-lg-4 col-md-6">
        <div class="service-card">
          <div class="service-img">
            <img src="<?php echo get_template_directory_uri(); ?>/img/service/2.png" alt="Intermodal Services">
    
          </div>
          <div class="service-content">
            <h5>Intermodal Services</h5>
            <p>
              Cost-effective transport using rail, road, and marine with minimal delays.
            </p>
            <a href="<?php echo site_url('/intermodal'); ?>" class="service-btn">
              Read More →
            </a>
          </div>
        </div>
      </div>

      <!-- Service Card -->
      <div class="col-lg-4 col-md-6">
        <div class="service-card">
          <div class="service-img">
            <img src="<?php echo get_template_directory_uri(); ?>/img/service/3.png" alt="Drayage Services">

          </div>
          <div class="service-content">
            <h5>Drayage Services</h5>
            <p>
              Fast container movement from ports and rail yards with full compliance.
            </p>
            <a href="<?php echo site_url('/drayage'); ?>" class="service-btn">
              Read More →
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
<style>
  .service-card {
  background: #fff;
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 10px 30px rgba(0,0,0,0.08);
  transition: all 0.35s ease;
  height: 100%;
}

.service-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 20px 45px rgba(0,0,0,0.15);
}

.service-img {
  position: relative;
  overflow: hidden;
}

.service-img img {
  width: 100%;
  height: 240px;
  object-fit: cover;
}

.service-img::after {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(180deg, transparent, rgba(0,0,0,0.6));
}

.service-icon {
  position: absolute;
  bottom: 15px;
  left: 15px;
  background: #fff;
  padding: 12px;
  border-radius: 50%;
  z-index: 2;
}

.service-icon img {
  width: 32px;
}

.service-content {
  padding: 25px;
}

.service-content h5 {
  font-weight: 700;
  margin-bottom: 12px;
}

.service-content p {
  color: #666;
  font-size: 15px;
}

.service-btn {
  display: inline-block;
  margin-top: 15px;
  color: #4a3aff;
  font-weight: 600;
  text-decoration: none;
}

.service-btn:hover {
  color: #1a1aff;
}

</style>
  <div class="container-fluid">
  <div class="fact-counter-area" style="background: url(<?php echo get_template_directory_uri(); ?>/img/fact/bg.png)">
    <div class="row justify-content-center">
      <div class="col-lg-3 col-md-6">
        <div class="single-fact-wrap">
          <h2>
            <span class="counter" data-count="150">0</span>+
          </h2>
          <h5>SHIPMENTS EACH DAY</h5>
        </div>
      </div>
      <div class="col-lg-3 col-md-6">
        <div class="single-fact-wrap">
          <h2>
            <span class="counter" data-count="2500">0</span>+
          </h2>
          <h5>DEDICATED CARRIER+</h5>
        </div>
      </div>
      <div class="col-lg-3 col-md-6">
        <div class="single-fact-wrap">
          <h2>
            <span class="counter" data-count="15000">0</span>+
          </h2>
          <h5>MILES COVER DAILY</h5>
        </div>
      </div>
      <div class="col-lg-3 col-md-6">
        <div class="single-fact-wrap after-none">
          <h2>
            <span class="counter" data-count="60">0</span>+
          </h2>
          <h5>AGENTS IN OUR NETWORK</h5>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="testimonial-area pd-top-115 pb-3">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6">
        <div class="section-title text-center mb-0">
          <h4 class="subtitle">TESTIMONIALS</h4>
          <h2 class="title">OUR CLIENT’S FEEDBACK</h2>
          <p class="content">
            Discover what our clients have to say about their journey with Cargo Convoy Logistics.
          </p>
        </div>
      </div>
    </div>
    <div class="testimonial-slider slider">
      <div class="item">
        <div class="single-testimonial-wrap">
          <div class="icon">
            <img src="<?php echo get_template_directory_uri(); ?>/img/testimonial/quote.png" alt="Cargo Convyo" />
          </div>
          <p>
            Cargo Convoy provides us with full visibility, accurate tracking, and timely delivery. An entirely trustworthy logistical partner.
          </p>
          <div class="client-wrap">
            <div class="thumb">
              <img src="<?php echo get_template_directory_uri(); ?>/img/testimonial/1.png" alt="Cargo Convyo" />
            </div>
            <div class="details">
              <h5>David R.</h5>
            </div>
          </div>
        </div>
      </div>
      <div class="item">
        <div class="single-testimonial-wrap">
          <div class="icon">
            <img src="<?php echo get_template_directory_uri(); ?>/img/testimonial/quote.png" alt="Cargo Convyo" />
          </div>
          <p>
            Time is of the essence when it comes to perishable foods. Cargo Convoy guarantees that every shipment arrives on time and with the highest care.
          </p>
          <div class="client-wrap">
            <div class="thumb">
              <img src="<?php echo get_template_directory_uri(); ?>/img/testimonial/2.png" alt="Cargo Convyo" />
            </div>
            <div class="details">
              <h5>Sarah M.</h5>
            </div>
          </div>
        </div>
      </div>
      <div class="item">
        <div class="single-testimonial-wrap">
          <div class="icon">
            <img src="<?php echo get_template_directory_uri(); ?>/img/testimonial/quote.png" alt="Cargo Convyo" />
          </div>
          <p>
            Their multimodal solutions improve delivery times while reducing our expenses. Cargo Convoy goes above and beyond in terms of value.
          </p>
          <div class="client-wrap">
            <div class="thumb">
              <img src="<?php echo get_template_directory_uri(); ?>/img/testimonial/3.png" alt="Cargo Convyo" />
            </div>
            <div class="details">
              <h5>Jonathan K.</h5>
            </div>
          </div>
        </div>
      </div>
      <div class="item">
        <div class="single-testimonial-wrap">
          <div class="icon">
            <img src="<?php echo get_template_directory_uri(); ?>/img/testimonial/quote.png" alt="Cargo Convyo" />
          </div>
          <p>
            They stand out for their response and transparency. Support is excellent, and we are always aware of the location of our cargo.
          </p>
          <div class="client-wrap">
            <div class="thumb">
              <img src="<?php echo get_template_directory_uri(); ?>/img/testimonial/2.png" alt="Cargo Convyo" />
            </div>
            <div class="details">
              <h5>Priya S.</h5>
            </div>
          </div>
        </div>
      </div>
      <div class="item">
        <div class="single-testimonial-wrap">
          <div class="icon">
            <img src="<?php echo get_template_directory_uri(); ?>/img/testimonial/quote.png" alt="Cargo Convyo" />
          </div>
          <p>
            Everything runs smoothly, from long-haul to drayage. With each cargo, Cargo Convoy provides us with peace of mind.
          </p>
          <div class="client-wrap">
            <div class="thumb">
              <img src="<?php echo get_template_directory_uri(); ?>/img/testimonial/2.png" alt="Cargo Convyo" />
            </div>
            <div class="details">
              <h5>Michael B.</h5>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<section class="contact-section position-relative text-center text-white">
  <!-- Background Image -->
  <div class="contact-bg"></div>

  <!-- Overlay -->
  <div class="overlay"></div>

  <!-- Content -->
  <div class="container position-relative z-2 py-5">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="glass-card p-5 rounded-4 shadow-lg">
          <h4 class="text-uppercase mb-3">Let's Talk</h4>
          <h2 class="fw-bold mb-4" >
            Ready to move your business forward?<br />
            Contact us or request a quick quote today!
          </h2>

          <div class="d-flex justify-content-center align-items-center gap-3 mb-4 flex-wrap">
            <div class="contact-icon text-dark rounded-circle d-flex align-items-center justify-content-center" style="background-color:#a6ce3a">
              <i class="fa fa-phone fa-lg"></i>
            </div>
            <div>
              <h6 class="text-uppercase text-light fw-semibold mb-0" >Call Us Anytime</h6>
              <h3 class="fw-bold mb-0">+1 (267) 513-0604</h3>
            </div>
          </div>

          <!-- <a href="<?php echo site_url('/contact'); ?>" 
             class="btn btn-warning text-dark fw-bold px-4 py-3 rounded-pill shadow-lg hover-lift">
            Contact Us <i class="fa fa-arrow-right ms-2"></i> -->
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
.contact-section {
  position: relative;
  min-height: 500px;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
}

/* Background Image */
.contact-bg {
  background: url('<?php echo get_template_directory_uri(); ?>/img/contact/1.png') no-repeat center/cover;
  position: absolute;
  inset: 0;
  z-index: 0;
  transform: scale(1.1);
  filter: brightness(0.6);
}

/* Overlay Layer */
.overlay {
  position: absolute;
  inset: 0;
  background: rgba(0, 0, 0, 0.08);
  z-index: 1;
}

/* Glassmorphic Card */
.glass-card {
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(15px);
  border: 1px solid rgba(255, 255, 255, 0.15);
  transition: all 0.3s ease-in-out;
}

.glass-card:hover {
  background: rgba(255, 255, 255, 0.15);
}

/* Icon Style */
.contact-icon {
  width: 60px;
  height: 60px;
  margin: 11px 18px 0px 0px;
}

/* Hover animation */
.hover-lift:hover {
  transform: translateY(-3px);
  transition: 0.3s ease;
}
</style>


<div class="blog-area pt-4 pb-4">
  <div class="container p-sm-0">
    <div class="row justify-content-center">
      <div class="col-lg-6">
        <div class="section-title text-center">
          <h4 class="subtitle">LATEST BLOG</h4>
          <h2 class="title">LATEST NEWS & ARTICLES</h2>
          <p class="content">
            Explore our latest updates and insights to stay informed about industry trends and our activities.
          </p>
        </div>
      </div>
    </div>

    <div class="row justify-content-center">
      <?php
        $args = array(
          'post_type'      => 'post',
          'posts_per_page' => 4,
          'orderby'        => 'date',
          'order'          => 'DESC'
        );
        $latest_blogs = new WP_Query($args);

        if ($latest_blogs->have_posts()) :
          while ($latest_blogs->have_posts()) : $latest_blogs->the_post();
      ?>
        <div class="col-lg-3 col-md-6">
          <div class="single-blog-inner">
            <div class="thumb">
              <?php if (has_post_thumbnail()) : ?>
                <a href="<?php the_permalink(); ?>">
                  <?php the_post_thumbnail('medium', ['alt' => get_the_title()]); ?>
                </a>
              <?php else : ?>
                <a href="<?php the_permalink(); ?>">
                  <img src="<?php echo get_template_directory_uri(); ?>/img/blog/default.png" alt="No Image">
                </a>
              <?php endif; ?>
            </div>
            <div class="details">
              <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
              <ul class="blog-meta">
                <li><i class="fa fa-user"></i> <?php the_author(); ?></li>
                <li><i class="fa fa-calendar"></i> <?php echo get_the_date('d M, Y'); ?></li>
              </ul>
              <a class="read-more-text" href="<?php the_permalink(); ?>">READ MORE</a>
            </div>
          </div>
        </div>
      <?php
          endwhile;
          wp_reset_postdata();
        endif;
      ?>
    </div>

    <div class="text-center">
      <a class="read-more-text btn btn-base" href="<?php echo  site_url('blog')?>" style="padding: 5px 17px; border-radius: 10px; color: #fff; font-size: 11px; font-weight: 700;">
        VIEW ALL BLOGS
      </a>
    </div>
  </div>
</div>



  <script type="text/javascript">
  $(document).ready(function() {
    $('.slider').slick({
      dots: true,
      infinite: true,
      speed: 300,
      slidesToShow: 3, // Show 3 slides in one row
      slidesToScroll: 1,
      autoplay: true,
      autoplaySpeed: 2000,
      responsive: [
        {
          breakpoint: 1024,
          settings: {
            slidesToShow: 2, // Adjust to 2 slides on medium screens
            slidesToScroll: 1,
          }
        },
        {
          breakpoint: 600,
          settings: {
            slidesToShow: 1, // Adjust to 1 slide on smaller screens
            slidesToScroll: 1,
          }
        }
      ]
    });
  });
</script>
<script>
$(document).ready(function () {
    $('.slider').slick({
        slidesToShow: 3,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 3000,
        arrows: false,
        dots: false,
        pauseOnHover: true,
        infinite: true,
        responsive: [
            {
                breakpoint: 1024,
                settings: {
                    slidesToShow: 2
                }
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 1
                }
            }
        ]
    });
});
</script>
<style>
.slider .item {
    padding: 15px;
}

.slick-prev,
.slick-next {
    background: #1e88e5;
    border-radius: 50%;
    width: 35px;
    height: 35px;
    z-index: 9;
}

.slick-prev:before,
.slick-next:before {
    color: #fff;
    font-size: 16px;
}
button.slick-next.slick-arrow{
    display: none !important;
}
button.slick-prev.slick-arrow{
  display: none !important;
}
.fact-counter-area {
    border-top: 5px solid var(--main-color);
    padding: 40px 45px 11px;
    transform: translate(0px, -114px);
    margin-bottom: -111px;
    margin-top: 150px !important;
}
</style>

  </body>
</html>
<?php
include('component/footer.php');
?>
