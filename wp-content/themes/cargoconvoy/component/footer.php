<div id="domainPopup" class="popup-overlay">
  <div class="popup-box">
    <div class="popup-icon">⚠️</div>
    <h2>This is the only official website of Cargo Convoy Inc.</h2>
    <p>
      Our only authorized domain is <a href="https://cargoconvoy.co">cargoconvoy.co</a>. We do not own or operate any
      other websites or domains.<br>If you come across any individual or entity falsely claiming to be an employee or
      representative of <strong>Cargo Convoy Inc.</strong>, please report it immediately to <a
        href="mailto:feedback@cargoconvoy.co">feedback@cargoconvoy.co</a>
    </p>
    <button class="popup-btn" onclick="closePopup()">Got it</button>
  </div>
</div>
<style>
  .popup-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.65);
    backdrop-filter: blur(4px);
    z-index: 9999;
  }

  .popup-box {
    background: #fff;
    width: 420px;
    max-width: 90%;
    margin: 15% auto;
    padding: 30px 25px;
    border-radius: 14px;
    text-align: center;
    animation: popupFade 0.5s ease;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
  }

  .popup-icon {
    font-size: 42px;
    margin-bottom: 10px;
  }

  .popup-box h2 {
    margin: 10px 0;
    font-size: 22px;
    color: #222;
  }

  .popup-box p {
    font-size: 15px;
    color: #555;
    line-height: 1.6;
  }

  .popup-btn {
    margin-top: 20px;
    padding: 10px 26px;
    background: linear-gradient(135deg, #007bff, #0056d2);
    color: #fff;
    border: none;
    border-radius: 25px;
    cursor: pointer;
    font-size: 15px;
    transition: all 0.3s ease;
  }

  .popup-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(0, 123, 255, 0.4);
  }

  @keyframes popupFade {
    from {
      opacity: 0;
      transform: scale(0.85);
    }

    to {
      opacity: 1;
      transform: scale(1);
    }
  }
</style>


<footer class='footer-area'>
  <div class='container'>
    <div class='row'>
      <div class='col-xl-6 col-md-6'>
        <div class='widget widget_about'>
          <div class='thumb'>
            <img src='<?php echo get_template_directory_uri(); ?>/img/logo-white.png' alt='Cargo Convoy Logo'
              width="60%" />
          </div>
          <div class='details'>
            <p>Cargo Convoy Inc delivers comprehensive logistic management and supply chain solutions, pioneering
              excellence in every service.</p>
            <ul class='social-media style-border'>
              <li>
                <Link to='https://www.facebook.com/cargoconvoy/?_rdr' aria-label='Facebook' target='_blank'
                  rel='noopener noreferrer'>
                <FaFacebookF />
                </Link>
              </li>
              <li>
                <Link
                  to='https://www.linkedin.com/company/96380307/admin/?lipi=urn%3Ali%3Apage%3Ad_flagship3_feed%3BZJ%2FYQY62QqSiz8czoXj0Hw%3D%3D'
                  aria-label='LinkedIn' target='_blank' rel='noopener noreferrer'>
                <FaLinkedinIn />
                </Link>
              </li>
              <li>
                <Link to='https://www.instagram.com/cargoconvoy/' aria-label='Instagram' target='_blank'
                  rel='noopener noreferrer'>
                <FaInstagram />
                </Link>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <div class='col-xl-2 col-md-6'>
        <div class='widget widget_nav_menu'>
          <h4 class='widget-title'>Useful Links</h4>
          <ul>
            <li>
              <a href='<?php echo site_url('/about'); ?>'>
                <i class="fa fa-arrow-right"></i> About Us
              </a>
            </li>
            <li>
              <a href='<?php echo site_url('/services'); ?>'>
                <i class="fa fa-arrow-right"></i> Services
              </a>
            </li>
            <li>
              <a href='<?php echo site_url('/blog'); ?>'>
                <i class="fa fa-arrow-right"></i> Blog
              </a>
            </li>
            <li>
              <a href='<?php echo site_url('/contact'); ?>'>
                <i class="fa fa-arrow-right"></i> Contact Us
              </a>
            </li>
            <li>
              <a href='<?php echo site_url('/terms-and-conditions'); ?>'>
                <i class="fa fa-arrow-right"></i> Terms and Conditions
              </a>
            </li>
            <li>
              <a href='<?php echo site_url('/credit-application'); ?>'>
                <i class="fa fa-arrow-right"></i> Credit Application
              </a>
            </li>
          </ul>
        </div>
      </div>
      <div class='col-xl-2 col-md-6'>
        <div class='widget widget_nav_menu'>
          <h4 class='widget-title'>Find us</h4>
          <p class="text-white" style="font-weight:500;"> <svg width="12" height="17" fill="none"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M6 0C7.0625 0 8.0625 0.28125 9 0.8125C9.90625 1.375 10.625 2.09375 11.1875 3C11.7188 3.9375 12 4.9375 12 6C12 6.625 11.9062 7.15625 11.7812 7.625C11.625 8.125 11.3438 8.71875 10.9375 9.4375C10.625 9.9375 10.0312 10.9375 9.125 12.375L7.28125 15.2812C7.09375 15.5938 6.8125 15.8125 6.5 15.9375C6.15625 16.0625 5.8125 16.0625 5.5 15.9375C5.15625 15.8125 4.90625 15.5938 4.71875 15.2812L2.875 12.375C1.9375 10.9375 1.34375 9.96875 1.0625 9.46875C0.625 8.71875 0.34375 8.125 0.21875 7.625C0.0625 7.15625 0 6.625 0 6C0 4.9375 0.25 3.9375 0.8125 3C1.34375 2.09375 2.0625 1.375 3 0.8125C3.90625 0.28125 4.90625 0 6 0ZM6 14.5L7.96875 11.375C8.78125 10.0625 9.34375 9.15625 9.625 8.71875C9.96875 8.09375 10.1875 7.625 10.3125 7.25C10.4375 6.90625 10.5 6.5 10.5 6C10.5 5.1875 10.2812 4.4375 9.875 3.75C9.46875 3.0625 8.9375 2.53125 8.25 2.125C7.5625 1.71875 6.8125 1.5 6 1.5C5.1875 1.5 4.4375 1.71875 3.75 2.125C3.0625 2.53125 2.5 3.0625 2.09375 3.75C1.6875 4.4375 1.5 5.1875 1.5 6C1.5 6.5 1.53125 6.90625 1.65625 7.28125C1.78125 7.65625 2.03125 8.125 2.40625 8.75C2.65625 9.1875 3.1875 10.0938 4.03125 11.4062C4.8125 12.6562 5.46875 13.6875 6 14.5ZM3.5 6C3.5 6.6875 3.71875 7.28125 4.21875 7.78125C4.71875 8.28125 5.3125 8.5 6 8.5C6.6875 8.5 7.25 8.28125 7.75 7.78125C8.25 7.28125 8.5 6.6875 8.5 6C8.5 5.3125 8.25 4.75 7.75 4.25C7.25 3.75 6.6875 3.5 6 3.5C5.3125 3.5 4.71875 3.75 4.21875 4.25C3.71875 4.75 3.5 5.3125 3.5 6Z"
                fill="#a6ce3a" />
            </svg> MAILING ADDRESS: 7119 PENNSYLVANIA AVE, UPPER DARBY, PA-19082</p>
          <p class="text-white" style="font-weight:500;">
            <svg width="12" height="17" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path
                d="M6 0C7.0625 0 8.0625 0.28125 9 0.8125C9.90625 1.375 10.625 2.09375 11.1875 3C11.7188 3.9375 12 4.9375 12 6C12 6.625 11.9062 7.15625 11.7812 7.625C11.625 8.125 11.3438 8.71875 10.9375 9.4375C10.625 9.9375 10.0312 10.9375 9.125 12.375L7.28125 15.2812C7.09375 15.5938 6.8125 15.8125 6.5 15.9375C6.15625 16.0625 5.8125 16.0625 5.5 15.9375C5.15625 15.8125 4.90625 15.5938 4.71875 15.2812L2.875 12.375C1.9375 10.9375 1.34375 9.96875 1.0625 9.46875C0.625 8.71875 0.34375 8.125 0.21875 7.625C0.0625 7.15625 0 6.625 0 6C0 4.9375 0.25 3.9375 0.8125 3C1.34375 2.09375 2.0625 1.375 3 0.8125C3.90625 0.28125 4.90625 0 6 0ZM6 14.5L7.96875 11.375C8.78125 10.0625 9.34375 9.15625 9.625 8.71875C9.96875 8.09375 10.1875 7.625 10.3125 7.25C10.4375 6.90625 10.5 6.5 10.5 6C10.5 5.1875 10.2812 4.4375 9.875 3.75C9.46875 3.0625 8.9375 2.53125 8.25 2.125C7.5625 1.71875 6.8125 1.5 6 1.5C5.1875 1.5 4.4375 1.71875 3.75 2.125C3.0625 2.53125 2.5 3.0625 2.09375 3.75C1.6875 4.4375 1.5 5.1875 1.5 6C1.5 6.5 1.53125 6.90625 1.65625 7.28125C1.78125 7.65625 2.03125 8.125 2.40625 8.75C2.65625 9.1875 3.1875 10.0938 4.03125 11.4062C4.8125 12.6562 5.46875 13.6875 6 14.5ZM3.5 6C3.5 6.6875 3.71875 7.28125 4.21875 7.78125C4.71875 8.28125 5.3125 8.5 6 8.5C6.6875 8.5 7.25 8.28125 7.75 7.78125C8.25 7.28125 8.5 6.6875 8.5 6C8.5 5.3125 8.25 4.75 7.75 4.25C7.25 3.75 6.6875 3.5 6 3.5C5.3125 3.5 4.71875 3.75 4.21875 4.25C3.71875 4.75 3.5 5.3125 3.5 6Z"
                fill="#a6ce3a" />
            </svg> PHYSICAL ADDRESS: ROSEMONT BUSINESS CAMPUS - 919 CONESTOGA ROAD BLDG. 3 SUITE 215 BRYN MAWR, PA 19010
          </p>
        </div>
      </div>
      <div class='col-xl-2 col-md-6'>
        <div class='widget widget_nav_menu'>
          <h4 class='widget-title'>Call us</h4>
          <p class="text-white" style="font-weight:500;"><i class="fa fa-phone" style="color:#a6ce3a"></i> +1 (267)
            513-0604</p>
        </div>
      </div>
    </div>
  </div>
</footer>
<!-- Footer Bottom Area -->
<div class="footer-bottom-area">
  <div class="container">
    <div class="row">
      <!-- Copyright Section -->
      <div class="col-lg-6 text-lg-start text-center">
        <div class="copyright-area">
          <p>
            © Copyright By <a href="<?php echo site_url('/'); ?>">Cargo Convoy Inc</a>, All rights reserved.
          </p>
        </div>
      </div>

      <!-- Privacy Policy Section -->
      <div class="col-lg-6 text-lg-end text-center">
        <ul>
          <!-- Uncomment the following line if Terms & Conditions is needed -->
          <!-- <li><a href="/term-conditions">Terms & Conditions</a></li> -->
          <li><a href="<?php echo site_url('/privacy-policy'); ?>" class="text-white">Privacy & Policy</a></li>
        </ul>
      </div>
    </div>
  </div>
</div>

<script>
  jQuery(document).ready(function ($) {
    $(document).on('click', '.delete-contact-form-data', function (e) {
      e.preventDefault();

      var contactId = $(this).data('id');
      var nonce = $(this).data('nonce'); // Get the nonce

      if (confirm('Are you sure you want to delete this entry?')) {
        // AJAX request to delete the data
        $.ajax({
          url: ajaxurl, // WordPress's AJAX handler
          type: 'POST',
          data: {
            action: 'delete_contact_form_data',
            delete_id: contactId,
            nonce: nonce // Send the nonce
          },
          success: function (response) {
            if (response.success) {
              alert(response.data.message);
              location.reload(); // Reload the page after deletion
            } else {
              alert('Error: ' + response.data.message);
            }
          },
          error: function () {
            alert('An error occurred. Please try again.');
          }
        });
      }
    });
  });
</script>
<script>
  window.addEventListener('load', function () {
    const domain = window.location.hostname;
    const popupShown = localStorage.getItem('cargoconvoy_popup_shown');

    if (domain === 'cargoconvoy.co' && !popupShown) {
      document.getElementById('domainPopup').style.display = 'block';
    }
  });

  function closePopup() {
    localStorage.setItem('cargoconvoy_popup_shown', 'true');
    document.getElementById('domainPopup').style.display = 'none';
  }
</script>