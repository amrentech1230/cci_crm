<?php
/**

 * Template Name: Contact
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
<div class="container">
  <div class="contact-area mg-top-120 mb-120">
    <div class="row g-0 justify-content-center">
      <div class="col-lg-7">
        <form method="post" action="" name="contactform" class="contact-form">
          <h3><b>GET A QUOTE</b></h3>
          <div class="row">
            <div class="col-md-6">
              <div class="single-input-inner">
                <label>
                  <i class="fa fa-user"></i>
                </label>
                <input type="text" placeholder="Your name" name="user_name" id="user_name"/>
              </div>
            </div>
            <div class="col-md-6">
              <div class="single-input-inner">
                <label>
                  <i class="fa fa-envelope" style="background-color:#a6ce3a"></i>
                </label>
                <input type="text" placeholder="Your email" name="user_email" />
              </div>
            </div>
            <div class="col-md-6">
              <div class="single-input-inner">
                <label>
                  <i class="fa fa-calculator"></i>
                </label>
                <input type="text" placeholder="Phone number" name="user_phone"  id="user_phone"/>
              </div>
            </div>
            <div class="col-md-6">
              <div class="single-input-inner">
                <label>
                  <i class="fa fa-file"></i>
                </label>
                <input type="text" placeholder="Subject" name="subject" id="subject"/>
              </div>
            </div>
            <div class="col-12">
              <div class="single-input-inner">
                <label>
                  <i class="fa fa-pencil"></i>
                </label>
                <textarea placeholder="Write message" name="message" id="message"></textarea>
              </div>
            </div>
            <div class="col-12">
              <!-- <button class="btn btn-base" type="submit" style="border: 1px solid #a6ce3a; font-size: 11px;">
                SEND MESSAGE
              </button> -->
              <input type="submit" class="btn btn-base" id="submit" value="SEND MESSAGE" style="border: 1px solid #a6ce3a; font-size: 11px;" />

            </div>
          </div>
        </form>
      </div>
      <div class="col-lg-5">
        <div class="contact-information-wrap">
          <h3><b>CONTACT INFORMATION</b></h3>
          <div class="single-contact-info-wrap">
            <h6>Contact Number:</h6>
            <div class="media">
              <div class="icon">
                <i class="fa fa-phone"></i>
              </div>
              <div class="media-body">
                <p>+1 (267) 513-0604</p>
              </div>
            </div>
          </div>
          <div class="single-contact-info-wrap">
            <h6>Mail Address:</h6>
            <div class="media">
              <div class="icon" style="background: #080c24;">
                <i class="fa fa-envelope"></i>
              </div>
              <div class="media-body">
                <p>info@cargoconvoy.co</p>
              </div>
            </div>
          </div>
          <div class="single-contact-info-wrap mb-0">
            <h6>Office Location:</h6>
            <div class="media">
              <div class="icon" style="background: #565969;">
                <i class="fa fa-map-marker"></i>
              </div>
              <div class="media-body">
                <p><strong>MAILING ADDRESS:</strong> 7119 PENNSYLVANIA AVE, UPPER DARBY, PA-19082</p>
                <p><strong>PHYSICAL ADDRESS:</strong> ROSEMONT BUSINESS CAMPUS - 919 CONESTOGA ROAD BLDG. 3 SUITE 215 BRYN MAWR, PA 19010:</p>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>

<!-- <div class="contact-g-map">
  <iframe
    src="https://www.google.com/maps/embed?pb=!3m2!1sen!2sin!4v1719432119825!5m2!1sen!2sin!6m8!1m7!1s2QEkQSKtmmUsJrzm1U-VJQ!2m2!1d39.95971616140046!2d-75.27233381246536!3f65.61442!4f0!5f0.7820865974627469"></iframe>
</div> -->

<script>
const scriptURL = 'https://script.google.com/macros/s/AKfycbxnDFF27j-FGS7Rf6Ejqyb_5xVCjsFGTpR-cQD2Qe3g5Dro_UyG4st4Reh1U7dE48ID/exec'
const form = document.forms['contactform']

form.addEventListener('submit', e => {
  e.preventDefault()

  fetch(scriptURL, {
    method: 'POST',
    body: new FormData(form)
  })
  .then(response => response.json())
  .then(data => {
    alert("Thank you! Your form was submitted successfully.")
    form.reset()
  })
  .catch(error => {
    console.error('Error!', error.message)
    alert("Something went wrong. Please try again.")
  })
})
</script>


<?php
include('component/footer.php');?>