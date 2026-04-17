<?php
/**

 * Template Name: Services
 */
include('component/header.php');?>
<div class="breadcrumb-area-new"
  style="background-image: url('<?php echo get_template_directory_uri(); ?>/img/banner/breadcrumb.png');">
  <div class="breadcrumb-overlay"></div>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-md-10 text-center">
        <div class="breadcrumb-content">
          <h1 class="breadcrumb-title">
            <?php the_title();?>
          </h1>

          <ul class="breadcrumb-list">
            <li>
              <a href="<?php echo site_url('/'); ?>">Home</a>
            </li>
            <li>
              <?php the_title();?>
            </li>
          </ul>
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
          <h2 class="title">OUR SERVICE FOR YOU</h2>
          <p>
            Quickly optimize cooperative models for long-term high-impact ROI. Dynamically drive innovative e-commerce and distributed paradigms.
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
<div class="call-to-contact-area pd-top-140  mb-4" style="margin-top: 9%;">
  <img src="<?php echo get_template_directory_uri(); ?>/img/contact/1.png" alt="Cargo Caonvyo" />
  <div class="container">
    <div class="row justify-content-end">
      <div class="col-xl-6 col-lg-7">
        <div class="cta-inner-wrap">
          <div class="section-title style-white mb-0">
            <h4 class="subtitle text-dark">LET’S TALK</h4>
            <h2 class="title">
              Request a quote today or contact us with any questions at
            </h2>
          </div>
          <div class="single-cta-wrap">
            <div class="icon">
              <i class="fa fa-phone"></i>
            </div>
            <div class="details">
              <h6>Have Any Question</h6>
              <h3>+1 (267) 513-0604</h3>
            </div>
          </div>
          <a class="btn btn-base" href="<?php echo site_url('/contact'); ?>">
            CONTACT US
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
include('component/footer.php');?>
