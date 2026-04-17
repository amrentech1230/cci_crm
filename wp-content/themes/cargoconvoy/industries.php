<?php
/**

 * Template Name: Industries
 */
include('component/header.php');?>
<style>
  .industry-card {
    background: #fff;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
    transition: all 0.35s ease;
    height: 100%;
  }

  .industry-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 22px 45px rgba(0, 0, 0, 0.15);
  }

  .industry-img img {
    width: 100%;
    height: 230px;
    object-fit: cover;
  }

  .industry-content {
    padding: 25px;
  }

  .industry-content h5 {
    font-weight: 700;
    margin-bottom: 10px;
  }

  .industry-content p {
    font-size: 15px;
    color: #666;
  }

  .industry-btn {
    display: inline-block;
    margin-top: 15px;
    padding: 10px 22px;
    background: #4a3aff;
    color: #fff;
    border-radius: 30px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s;
  }

  .industry-btn:hover {
    background: #1a1aff;
    color: #fff;

  }

  .industry-card-v2 {
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    height: 100%;
    transition: all 0.4s ease;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
  }

  .industry-card-v2:hover {
    transform: translateY(-12px);
    box-shadow: 0 25px 55px rgba(74, 58, 255, 0.25);
  }

  /* Image Section */
  .industry-img-v2 {
    position: relative;
    height: 260px;
    overflow: hidden;
  }

  .industry-img-v2 img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
  }

  .industry-card-v2:hover img {
    transform: scale(1.08);
  }

  /* Overlay */
  .industry-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(0, 0, 0, 0.1), rgba(0, 0, 0, 0.75));
    display: flex;
    align-items: flex-end;
    padding: 25px;
  }

  .industry-overlay h5 {
    color: #fff;
    font-size: 20px;
    font-weight: 700;
    margin: 0;
  }

  /* Content */
  .industry-content-v2 {
    padding: 28px;
  }

  .industry-content-v2 p {
    color: #666;
    font-size: 15px;
    line-height: 1.6;
    margin-bottom: 20px;
  }

  /* Button */
  .industry-btn-v2 {
    display: inline-block;
    padding: 12px 28px;
    border-radius: 50px;
    background: linear-gradient(135deg, #4a3aff, #1a1aff);
    color: #fff;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
  }

  .industry-btn-v2:hover {
    background: linear-gradient(135deg, #1a1aff, #4a3aff);
    transform: translateX(6px);
    color: #fff;
  }
</style>

<div class="breadcrumb-area-new"
  style="background-image: url('<?php echo get_template_directory_uri(); ?>/img/banner/breadcrumb.png');">
  <div class="breadcrumb-overlay"></div>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-md-10 text-center">
        <div class="breadcrumb-content">
          <h1 class="breadcrumb-title">
            <?php the_title(); ?>
          </h1>

          <ul class="breadcrumb-list">
            <li>
              <a href="<?php echo site_url('/'); ?>">Home</a>
            </li>
            <li>
              <?php the_title(); ?>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>


<!-- Industries Section -->
<div class="service-area pt-5 pb-5" style="background:#f8f9fc;">
  <div class="container">

    <div class="row justify-content-center mb-4">
      <div class="col-lg-7">
        <div class="section-title text-center">
          <h4 class="subtitle">INDUSTRIES</h4>
          <h2 class="title">Industries We Serve</h2>
          <p>
            Customized logistics solutions across multiple industries worldwide.
          </p>
        </div>
      </div>
    </div>

    <div class="row">

      <div class="col-lg-4 col-md-6 mb-4">
        <div class="industry-card-v2">

          <div class="industry-img-v2">
            <img src="https://unifylogisticsolutions.com/service_image/2025-07-15-073942000000_2.webp"
              alt="Agriculture Industry">

            <div class="industry-overlay">
              <h5>Agriculture</h5>
            </div>
          </div>

          <div class="industry-content-v2">
            <p>
              End-to-end logistics solutions for fresh produce, grains, and agricultural goods.
            </p>

            <a href="<?php echo esc_url( site_url('agricultural-shipping-products-logistics-services') ); ?>"
              class="industry-btn-v2">
              View Industry →
            </a>
          </div>

        </div>
      </div>


      <div class="col-lg-4 col-md-6 mb-4">
        <div class="industry-card-v2">

          <div class="industry-img-v2">
            <img src="https://unifylogisticsolutions.com/service_image/2025-07-15-073942000000_2.webp"
              alt="Agriculture Industry">

            <div class="industry-overlay">
              <h5>Pharmaceutical</h5>
            </div>
          </div>

          <div class="industry-content-v2">
            <p>
              Reliable and temperature-controlled logistics solutions for pharmaceutical products, medical supplies, and
              healthcare shipments.
            </p>

            <a href="<?php echo esc_url( site_url('pharmaceutical-shipping-products-logistics-services') ); ?>"
              class="industry-btn-v2">
              View Industry →
            </a>
          </div>

        </div>
      </div>

      <div class="col-lg-4 col-md-6 mb-4">
        <div class="industry-card-v2">

          <div class="industry-img-v2">
            <img src="https://unifylogisticsolutions.com/service_image/2025-07-15-073942000000_2.webp"
              alt="Car Parts Shipping & Automotive Logistics">

            <div class="industry-overlay">
              <h5>Car Parts Shipping & Automotive Logistics Services</h5>
            </div>
          </div>

          <div class="industry-content-v2">
            <p>
              Efficient transportation solutions for automotive parts, components, and
              vehicle accessories with secure handling and timely delivery across supply chains.
            </p>

            <a href="<?php echo site_url('car-parts-shipping-automotive-logistics-services'); ?>"
              class="industry-btn-v2">
              View Industry →
            </a>
          </div>

        </div>
      </div>

    </div>

  </div>
</div>



<?php include('component/footer.php');?>