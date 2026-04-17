<?php
/**

 * Template Name: About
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
<section class="transportation">
  <div class="container">
    <div class="row">
      <div class="col-md-8">
        <div class="about-inner">
          <h2 class="title">ABOUT US</h2>
          <div class="section-title mb-0">
            <p>
              At Cargo Convoy, we see ourselves as more than just a company—we are a dedicated partner to businesses seeking efficiency, cost-effectiveness, and sustainability in their logistics operations. Our passion lies in revolutionizing the truck freight industry, driven by our desire to tackle its inherent challenges and create a seamless, optimized experience for both shippers and carriers.
            </p>
            <p>
              The US freight market is a complex puzzle with numerous regional carriers and shippers. Our online platform brings all these pieces together, forming a vast carrier network of small fleets and owner-operators, and connecting them with the demands of over 100,000 shippers. Say goodbye to expensive third-party logistics providers—Cargo Convoy is all about fostering efficient supply and demand matching.
            </p>
          </div>
          <div class="contact-btton">
            <ul>
              <li><a href="<?php echo site_url('/contact'); ?>">Discover More</a></li>
              <li class="d-flex align-items-center">
                <i class="icon-phone"></i>
                <div class="text">
                  <span>Call Anytime</span><br>
                  <span class="number"><b>+1 (267) 513-0604</b></span>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <span class="about"></span>
        <img class="img-2" src="<?php echo get_template_directory_uri(); ?>/img/about-right.png" alt="Cargo Convoy" />
      </div>
    </div>
  </div>
</section>
<section class="choose-us" style="padding: 40px 0;">
  <div class="container">
    <div class="section-title mt-lg-0 mt-5 text-center">
      <h2 class="title">WHY CHOOSE FOR US?</h2>
      <p>
        At Cargo Convoy, we are committed to delivering excellence in logistics through our global service reach, punctual delivery performance, and round-the-clock customer support.
      </p>
    </div>
    <div class="row">
      <div class="col-md-4">
        <div class="choose">
        <i class="fa fa-globe"></i>
          <h3>GLOBAL SERVICE</h3>
          <hr>
          <p>Experience comprehensive management and coordination of goods, information, and resources across international borders.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="choose">
        <i class="fa fa-truck"></i>
          <h3>ON TIME DELIVERY</h3>
          <hr>
          <p>Reduce the risk of delays and enhance overall delivery performance with our reliable service.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="choose">
        <i class="fa fa-headphones"></i>
          <h3>24/7 SUPPORT</h3>
          <hr>
          <p>Count on our dedicated team of staff available around the clock to provide you with responsive, 24/7 support.</p>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="our-mission">
  <div class="container">
    <div class="section-title mt-lg-0 mt-5 text-center">
      <h4 class="subtitle style-2">OUR GOAL</h4>
      <h2 class="title">CONSTANT INNOVATION</h2>
    </div>
    <div class="row">
      <div class="col-md-4">
        <div class="box">
          <h4>Mission</h4>
          <h6>We offer customer-oriented logistics solutions.</h6>
          <p>
            Our mission is to become the No. 1 and most trusted 3PL solutions provider. We are dedicated to providing on-time and safe deliveries, with a primary focus on customer satisfaction. By leveraging advanced technology and our team's expertise, we aim to be your one-stop solution for all your logistics needs and requirements.
          </p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="box">
          <h4>Vision</h4>
          <h6>Transporting Quality to Enhance Your Business.</h6>
          <p>
            At Cargo Convoy, we envision becoming the holistic gateway for all your logistics needs. Our dedicated team is committed to offering innovative, efficient, and customized digital solutions to our clients. With trained and experienced professionals, we consistently deliver best-in-class services to enhance your business.
          </p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="box">
          <h4>History</h4>
          <h6>Logistics Business - Supplier of Transport Solutions.</h6>
          <p>
            Cargo Convoy Inc. was founded in 2023 with a commitment to creating innovative solutions for logistics challenges. We pride ourselves on offering cutting-edge technology and exceptional customer service. Our goal is to provide the most effective and practical end-to-end logistics solutions.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
include('component/footer.php');?>
