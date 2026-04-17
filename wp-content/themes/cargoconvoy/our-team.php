<?php
/**

 * Template Name: Our Team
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
<section style="padding:80px 0;background:#f8f9fa;">
  <div class="container">
    <div class="row text-center">

      <!-- Founder -->
      <div class="col-md-6 mb-5">
        <div
          style="background:#fff;padding:30px;border-radius:15px;box-shadow:0 10px 30px rgba(0,0,0,0.1);transition:0.4s;"
          onmouseover="this.style.transform='translateY(-10px)';this.style.boxShadow='0 20px 40px rgba(0,0,0,0.2)';"
          onmouseout="this.style.transform='translateY(0px)';this.style.boxShadow='0 10px 30px rgba(0,0,0,0.1)';">

          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/team/cfo.png" alt="Rajinder Singh"
            style="width:220px;height:220px;object-fit:cover;border-radius:50%;border:6px solid #2c5364;margin-bottom:20px;">

          <h3 style="font-weight:700;color:#2c5364;">RAJINDER SINGH</h3>
          <!-- <p style="color:#777;font-weight:500;margin-bottom:0;">Founder</p> -->
        </div>
      </div>

      <!-- CEO -->
      <div class="col-md-6 mb-5">
        <div
          style="background:#fff;padding:30px;border-radius:15px;box-shadow:0 10px 30px rgba(0,0,0,0.1);transition:0.4s;"
          onmouseover="this.style.transform='translateY(-10px)';this.style.boxShadow='0 20px 40px rgba(0,0,0,0.2)';"
          onmouseout="this.style.transform='translateY(0px)';this.style.boxShadow='0 10px 30px rgba(0,0,0,0.1)';">


          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/team/owner.png" alt="Amrendra Kumar"
            style="width:220px;height:220px;object-fit:cover;border-radius:50%;border:6px solid #2c5364;margin-bottom:20px;">

          <h3 style="font-weight:700;color:#2c5364;">AMRENDRA KUMAR</h3>
          <!-- <p style="color:#777;font-weight:500;margin-bottom:0;">CEO</p> -->
        </div>
      </div>

    </div>
  </div>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-10 text-center">

        <h2 style="font-size:36px;font-weight:700;color:#2c5364;margin-bottom:30px;">
          Message from the Founders
        </h2>

        <p style="font-size:17px;line-height:1.8;color:#555;margin-bottom:20px;">
          With over a decade of experience in the supply chain and logistics industry, we lead a dedicated team of
          professionals committed to delivering innovative and customized logistics solutions to clients across diverse
          sectors. As the CEO of Cargo Convoy INC, I, Rajinder Singh, am responsible for shaping the company’s vision,
          driving strategic growth, and ensuring strong execution to achieve sustained profitability.
        </p>

        <p style="font-size:17px;line-height:1.8;color:#555;">
          Throughout our career, we have consistently demonstrated leadership by guiding cross-functional teams in
          fast-paced and dynamic environments. Our ability to adapt to changing industry standards and embrace emerging
          technologies has been a key factor in our continued success. We are passionate about leveraging technology to
          solve complex challenges and support businesses in achieving operational excellence and long-term growth.
        </p>

        <div style="margin-top:40px;">
          <span style="display:inline-block;width:60px;height:4px;background:#2c5364;border-radius:5px;"></span>
        </div>

      </div>
    </div>
  </div>
</section>

<?php
include('component/footer.php');?>