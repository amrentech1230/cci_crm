<?php
/**
 * Template Name: Landing Form
 */
?>
<?php
// ✅ Handle AJAX request
if (isset($_POST['ajax'])) {
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $phone = trim($_POST['phone']);
  $service = trim($_POST['service']);
  $message = trim($_POST['message']);

  $to = "sumit@geeshasolutions.com";
  $subject = "New Logistics Service Request from $name";
  $body = "
    <h3>New Request Details</h3>
    <p><strong>Name:</strong> $name</p>
    <p><strong>Email:</strong> $email</p>
    <p><strong>Phone:</strong> $phone</p>
    <p><strong>Service:</strong> $service</p>
    <p><strong>Message:</strong><br>$message</p>
  ";
  $headers = "MIME-Version: 1.0\r\n";
  $headers .= "Content-type:text/html;charset=UTF-8\r\n";
  $headers .= "From: <$email>\r\n";

  if (mail($to, $subject, $body, $headers)) {
    echo "success";
  } else {
    echo "error";
  }
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Logistics Partner Landing Page</title>

  <!-- ✅ Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- ✅ Font Awesome 6 -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">

  <!-- ✅ Google Font (Poppins) -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
    }

    .landing-top {
      border-bottom-left-radius: 30px;
      border-bottom-right-radius: 30px;
    }

    .info-box {
      border-left: 4px solid #a6ce3a;
    }

    .landing-form-section .form-control,
    .landing-form-section .form-select {
      border-radius: 8px;
      border: 1px solid #ddd;
    }

    .landing-form-section .btn-primary {
      background-color: #a6ce3a;
      border: none;
      transition: all 0.3s ease;
    }

    .landing-form-section .btn-primary:hover {
      background-color: #8ebf30;
      border: none;
    }

    .cta-strip {
      background-color: #fff;
      border-top: 1px solid #eee;
    }

    h2,
    h4 {
      color: #333;
    }

    .landing-form-section .btn-primary {
      background-color: #a6ce3a;
      border: none;
      transition: all 0.3s ease;
    }

    .landing-form-section .btn-primary:hover {
      background-color: #8dbb2e;
    }
  </style>
</head>

<body>

  <!-- 🌿 HERO / TOP SECTION -->
<section class="landing-top py-5 text-white" style="background-color: #a6ce3a;">
  <div class="container">
    <div class="row align-items-center">
      
      <!-- Left Content -->
      <div class="col-lg-8 pe-lg-5">
        <h2 class="fw-bold mb-3">Free Setup for Logistics Partners</h2>
        <h3 class="fw-semibold mb-4">Begin Your Logistics Partnership in a Smart Way</h3>
        
        <p class="mb-3">
          Contact <strong>Cargo Convoy</strong> and make your logistics operations fully compliant, simpler, and faster — with <strong>zero setup cost</strong>.
        </p>
        <p class="mb-4">
          Whether you require <strong>OTR</strong>, <strong>Drayage</strong>, or <strong>Intermodal</strong> support, we’ll help you onboard efficiently and start shipping with confidence.
        </p>

        <a href="tel:+12675130604" class="btn btn-light fw-semibold px-4 py-2 rounded-pill shadow-sm text-uppercase">
          Get Started Now
        </a>
      </div>

      <!-- Right Box -->
      <div class="col-lg-4 mt-4 mt-lg-0">
        <div class="info-box p-4 bg-white text-dark rounded-3 shadow-sm h-100">
          <h5 class="fw-bold mb-3" style="color: #a6ce3a;">Why Partner With Us</h5>
          <p class="mb-0">
            Our integrated logistics solutions boost performance, save time, and reduce costs. 
            With <strong>Cargo Convoy</strong>, you gain a single point of coordination for every freight service — 
            ensuring seamless, visible, and efficient operations from start to end.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>


  <!-- 🧾 FORM & SERVICES SECTION -->
  <section class="landing-form-section py-5 bg-light">
    <div class="container">
      <div class="row g-4">

        <!-- Left: Form -->
        <div class="col-lg-6">
          <div class="p-4 bg-white rounded shadow-sm h-100">
            <h4 class="fw-bold mb-3" style="color:#a6ce3a;">Submit Your Details</h4>
            <form id="quoteForm">
              <div class="mb-3">
                <label class="form-label fw-semibold">Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Phone</label>
                <input type="text" name="phone" class="form-control" placeholder="Enter your phone number" required>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Select Service</label>
                <select name="service" class="form-select" required>
                  <option value="">Choose a service</option>
                  <option>OTR (Over The Road)</option>
                  <option>Drayage</option>
                  <option>Intermodal</option>
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Message</label>
                <textarea name="message" class="form-control" rows="3" placeholder="Your message"></textarea>
              </div>
              <button type="submit" class="btn btn-primary w-100 fw-semibold">
                <i class="fa fa-paper-plane me-2"></i> Submit Request
              </button>
              <div id="formMessage" class="mt-3 text-center fw-semibold"></div>
            </form>
          </div>
        </div>

        <!-- Right: Info -->
        <div class="col-lg-6">
          <div class="p-4 bg-white rounded shadow-sm h-100">
            <h4 class="fw-bold mb-3" style="color:#a6ce3a;">About Our Services</h4>
            <p>We present a complete range of customized logistics services to your business operations:</p>
            <ul class="list-unstyled">
              <li class="mb-2"><i class="fa-solid fa-truck me-2 text-success"></i><strong>OTR (Over The Road):</strong>
                 A reliable nationwide freight management for regional and long-haul routes.</li>
              <li class="mb-2"><i class="fa-solid fa-ship me-2 text-success"></i><strong>Drayage:</strong> Efficient port-to-warehouse container movement for streamlined supply chain.</li>
              <li class="mb-2"><i class="fa-solid fa-train me-2 text-success"></i><strong>Intermodal:</strong> Cost-efficient and flexible transport integrating rail and truck for optimal coverage.</li>
              <li class="mb-2"><i class="fa-solid fa-box-open me-2 text-success"></i><strong>End-to-End Support:</strong> Starting from the pickup to the final delivery, we manage every step with precision.</li>
            </ul>
            <p class="text-muted mb-0">At Cargo Convoy, we focus on our mission to simplify logistics, deliver countable performance, and strengthen your operations.</p>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- 📞 CTA FOOTER -->
<section class="cta-strip py-3 bg-light border-top border-bottom">
  <div class="container">
    <div class="row align-items-center text-center text-md-start">
      <div class="col-md-5 mb-2 mb-md-0">
        <p class="mb-0 fw-semibold fs-5 text-dark">
          Already Doing Business With Us?
        </p>
      </div>
      <div class="col-md-5 mb-3 mb-md-0">
        <p class="mb-0 text-secondary">
          Let’s expand your logistics capabilities — scale smarter, explore new routes, and optimize costs.
        </p>
      </div>
      <div class="col-md-2 text-md-end">
        <a href="tel:+12675130604" class="btn btn-primary px-4 fw-semibold w-100 w-md-auto">
          <i class="fa fa-phone me-2"></i> Free Consultation
        </a>
      </div>
    </div>
  </div>
</section>

  <script>
    jQuery(document).ready(function ($) {
      $('#quoteForm').on('submit', function (e) {
        e.preventDefault();
        $('#formMessage').html('<div class="text-info">⏳ Sending...</div>');

        $.ajax({
          type: 'POST',
          url: '<?php echo admin_url("admin-ajax.php"); ?>', // ✅ WordPress AJAX URL
          data: $(this).serialize() + '&action=send_quote_form',
          success: function (response) {
            if (response === 'success') {
              $('#formMessage').html(
                '<div class="alert alert-success mt-3 mb-0">✅ Sent successfully!</div>');
              $('#quoteForm')[0].reset();
            } else {
              $('#formMessage').html(
                '<div class="alert alert-danger mt-3 mb-0">❌ Failed to send. Try again.</div>');
            }
          },
          error: function () {
            $('#formMessage').html(
              '<div class="alert alert-danger mt-3 mb-0">⚠️ Something went wrong.</div>');
          }
        });
      });
    });
  </script>


  <!-- ✅ Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>