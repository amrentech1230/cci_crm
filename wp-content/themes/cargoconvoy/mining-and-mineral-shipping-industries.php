<?php
/**

 * Template Name: Mining and Mineral Shipping Industries
 */
include('component/header.php');?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
  .industry-card {
    background: #fff;
    padding: 30px;
    text-align: center;
    border-radius: 10px;
    transition: 0.3s;
    height: 100%;
  }

  .industry-card i {
    font-size: 40px;
    color: #a6ce3a;
    margin-bottom: 15px;
  }

  .industry-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
  }

  .industry-list {
    list-style: none;
    padding: 0;
  }

  .industry-list li {
    margin-bottom: 10px;
    font-weight: 500;
  }

  .process-step {
    background: #a6ce3a;
    color: #fff;
    font-size: 24px;
    font-weight: bold;
    padding: 30px;
    border-radius: 50%;
    width: 120px;
    height: 120px;
    margin: auto;
  }

  .process-step span {
    display: block;
    font-size: 14px;
    font-weight: normal;
  }

  .industry-cta {
    background: linear-gradient(90deg, #dfebc0, #98bd36);
    color: #fff;
    padding: 80px 0;
  }

  .industry-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 30px 15px;
    text-align: center;
    font-size: 28px;
    transition: all 0.3s ease;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    cursor: pointer;
  }

  .industry-card h6 {
    margin-top: 12px;
    font-size: 16px;
    font-weight: 600;
  }

  .industry-card:hover {
    transform: translateY(-8px);
    background: #0d6efd;
    color: #fff;
  }

  .industry-card:hover h6 {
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
            Mining & Mineral Shipping & Logistics Services
          </h1>

          <ul class="breadcrumb-list">
            <li>
              <a href="<?php echo site_url('/'); ?>">Home</a>
            </li>
            <li>
              Mining & Mineral Shipping & Logistics Services
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

<section class="industry-about py-5">
  <div class="container">
    <div class="row align-items-center gy-4">
      <div class="col-lg-6">
        <h2>Reliable Transport Solutions for Mining Operations</h2>
        <p>The transportation of minerals and raw materials is not just about moving goods from one place to another. It
          is about strength, planning, and precision. The mining shipments consist of bulk goods like coal, iron ore,
          and other aggregate materials. At Cargo Convoy, our goal is simple: we assist mining businesses in
          streamlining their logistics through our well-coordinated and reliable shipping services.</p>
        <p>Our main focus is on developing an efficient transport plan that facilitates smooth transportation from the
          point of extraction to the point of processing or the point of destination. This way, businesses will be able
          to carry on with their activities without any hitches.</p>

      </div>
      <div class="col-lg-6">
        <img src="https://cargoconvoy.co/wp-content/uploads/2026/03/pexels-yanqing-xu-894779364-29399463-scaled.jpg"
          alt="Agricultural Logistics" class="img-fluid rounded">
      </div>
    </div>
  </div>
</section>

<section class="industry-services bg-light py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2>Our Mining & Mineral Shipping Capabilities</h2>
    </div>

    <div class="row gy-4">

      <div class="col-md-3">
        <div class="industry-card">
          <i class="fa-solid fa-temperature-low"></i>
          <h4>Bulk Minerals & Raw Materials</h4>
          <p style="font-size:15px;">
            We handle the transportation of large quantities of minerals like coal, iron ore, and limestone through
            proper planning of loading and transportation. This method helps in the proper distribution of weights for
            smooth handling, thus preventing delays in transportation.
          </p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="industry-card">
          <i class="fa-solid fa-pills"></i>
          <h4>Heavy Load Transportation</h4>
          <p style="font-size:15px;">
            Mining loads need strength and stability for handling. We ensure safe and efficient transportation services
            for the conveyance of materials. Emphasis is also laid on proper loading of materials, especially heavy
            materials, so that they do not shift during transportation.
          </p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="industry-card">
          <i class="fa-solid fa-kit-medical"></i>
          <h4>Mining Supply Chain Logistics</h4>
          <p style="font-size:15px;">
            Through our structured logistics services, we allow mines, storage locations, and processing centers to be
            connected in a seamless manner. This enables a continuous flow of resources and reduces any gaps in the
            process.
          </p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="industry-card">
          <i class="fa-solid fa-shield-halved"></i>
          <h4>Bulk Shipment Delivery</h4>
          <p style="font-size:15px;">
            Handling of large shipments is done with appropriate planning and safe loading, which ensures timely and
            damage-free delivery. We also make sure that bulk shipments are transported efficiently without causing
            unwanted delays.
          </p>
        </div>
      </div>

      <!-- <div class="col-md-3">
        <div class="industry-card">
          <i class="fa-solid fa-shield-halved"></i>
          <h4>Urgent & Time-Critical Shipments</h4>
          <p style="font-size:15px;">
            For situations that require faster movement, we have a priority shipping option that will meet the set
            deadline requirements. Our team works well to ensure that we handle urgent situations well.
          </p>
        </div>
      </div> -->

    </div>
  </div>
</section>

<section class="industry-why py-5">
  <div class="container">
    <div class="row align-items-center gy-4">
      <div class="col-lg-6">
        <img src="https://cargoconvoy.co/wp-content/uploads/2026/03/pexels-tima-miroshnichenko-6169052-scaled.jpg"
          class="img-fluid rounded" alt="Why Choose Cargo Convoy">
      </div>
      <div class="col-lg-6">
        <h2>Why Mining Businesses Choose Cargo Convoy</h2>
        <p>Cargo Convoy supports mining operations by ensuring there is a constant and timely flow of goods. This is
          achieved by:</p>
        <ul class="industry-list">
          <li>✔ Scheduled and reliable transport plans</li>
          <li>✔ Safe movement of goods</li>
          <li>✔ Reliable transport partners</li>
          <li>✔ Tracking of goods</li>
          <li>✔ Flexible logistics support</li>
        </ul>
        <p>We take the time to learn about your business so that we can build solutions that keep your business running
          smoothly.</p>
      </div>
    </div>
  </div>
</section>

<section class="industry-cta">
  <div class="container text-center">
    <h2>Need Fast and Reliable Mining & Mineral Shipping?</h2>
    <p>Cargo Convoy ensures that your resources are delivered securely, on time, and with no interruptions for your
      business needs.</p>
    <a href="<?php echo site_url('/contact'); ?>" class="btn btn-primary">
      Request a Quote
    </a>
  </div>
</section>

<?php include('industries-we-serve.php');?>




<section class="industry-compliance bg-light py-5">
  <div class="container">
    <div class="row align-items-center gy-4">
      <div class="col-lg-6">
        <h2>Compliance & Secure Handling</h2>
        <p>Safety and process control are key considerations for transporting minerals.</p>
        <ul class="industry-list">
          <li>✔ The use of structured loading and unloading</li>
          <li>✔ The use of reliable transport companies</li>
          <li>✔ Planning for each consignment</li>
          <li>✔ This ensures that risks are reduced and that the products are kept safe throughout the journey.</li>
        </ul>
        <p>This not only reduces risks involved in logistics but also keeps goods safe throughout the transportation
          journey.</p>
      </div>
      <div class="col-lg-6">
        <img src="https://cargoconvoy.co/wp-content/uploads/2026/03/pexels-rdne-7363102-scaled.jpg"
          class="img-fluid rounded">
      </div>
    </div>
  </div>
</section>

<section class="industry-tech py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2>Technology & Shipment Visibility</h2>
      <p style="font-size: 15px;">However, for operations to be efficient, it’s essential to have better visibility.
        This can be achieved by:</p>
    </div>

    <div class="row gy-4">
      <div class="col-md-4">
        <div class="industry-card">
          <i class="fa fa-map-marker"></i>
          <h4>Real-Time Tracking</h4>
          <p style="font-size: 15px;">Keep yourself updated about the location of the shipment.</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="industry-card">
          <i class="fa fa-thermometer-half"></i>
          <h4>Performance Insights</h4>
          <p style="font-size: 15px;">Plan better by using the data.</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="industry-card">
          <i class="fa fa-bar-chart"></i>
          <h4>Proactive Communication</h4>
          <p style="font-size: 15px;">Get timely updates whenever required.</p>
        </div>
      </div>

      <!-- <p>This enables them to plan effectively and prevent any unexpected disruptions.</p> -->
    </div>
  </div>
</section>

<section class="industry-challenges bg-light py-5">
  <div class="container">

    <div class="text-center mb-4">
      <h2 class="fw-bold">Challenges We Help Solve</h2>
      <!-- <p class="text-muted mt-2">
        Pharmaceutical shipments are face operational complexities. Cargo Convoy is structured for address the key
        logistics challenges like:
      </p> -->
    </div>

    <div class="table-responsive">
      <table class="table table-bordered align-middle text-center bg-white shadow-sm">
        <thead class="table-light">
          <tr>
            <th>Challenges</th>
            <th>Our Solutions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>❌ We optimized the route and time planning</td>
            <td>✅ Faced uncertain delivery times</td>
          </tr>
          <tr>
            <td>❌ Safely handled bulk and heavy materials</td>
            <td>✅ Difficulty in handling and transporting heavy materials</td>
          </tr>
          <tr>
            <td>❌ Incorporated better communication and coordination systems</td>
            <td>✅ Lack of coordination among different places</td>
          </tr>
        </tbody>
      </table>
    </div>
    <!-- <p class="text-center">Our proactive logistics management can secure delivery outcomes and ensure consistent.</p> -->

  </div>
</section>


<section style="background-color:#fff; padding:70px 0;">
  <div class="container">

    <div style="text-align:center; margin-bottom:50px;">
      <h2 style="font-weight:700; font-size:34px;">Case Studies</h2>
      <!-- <p style="color:#6c757d; max-width:700px; margin:auto;">
        Real-world logistics solutions delivering measurable results.
      </p> -->
    </div>

    <!-- CASE STUDY 1 -->
    <div style="background:#ffffff; border-radius:15px; padding:35px; margin-bottom:40px; 
                box-shadow:0 15px 40px rgba(0,0,0,0.06); position:relative; overflow:hidden;">

      <!-- Left Accent Border -->
      <div style="position:absolute; left:0; top:0; bottom:0; width:6px; background:#28a745;"></div>

      <h4 style="font-weight:600; margin-bottom:20px;">
        🚚 Case Study 1: Improving Bulk Mineral Deliveries
      </h4>

      <div class="row">
        <div class="col-md-4">
          <h6 style="color:#dc3545; font-weight:600;">❌ Challenge</h6>
          <p style="font-size:15px;">
            One supplier was having issues regarding the delivery schedule for bulk minerals.
          </p>
        </div>

        <div class="col-md-4">
          <h6 style="color:#007bff; font-weight:600;">⚙️ Cargo Convoy’s Solution</h6>
          <p style="font-size:15px;">
            Our team was also able to come up with a solution for this challenge through a structured dispatch system
            that included optimized routing. This ensured that bulk minerals were transported not only efficiently but
            also on time.
          </p>
        </div>

        <div class="col-md-4">
          <h6 style="color:#28a745; font-weight:600;">✅ Results We Delivered</h6>
          <ul style="padding-left:18px; font-size:15px;">
            <li>We delivered more consistent and predictable deliveries</li>
            <li>Operational disruptions were reduced</li>
            <li>Better coordination between teams was offered</li>
            <li>We delivered improved reliability</li>
          </ul>
        </div>
      </div>

      <!-- <p style="margin-top:15px;">
        This reply helped the organisation maintain product surprising even as scaling distribution safely.
      </p> -->

    </div>

    <!-- CASE STUDY 2 -->
    <div style="background:#ffffff; border-radius:15px; padding:35px; 
                box-shadow:0 15px 40px rgba(0,0,0,0.06); position:relative; overflow:hidden;">

      <!-- Left Accent Border -->
      <div style="position:absolute; left:0; top:0; bottom:0; width:6px; background:#ffc107;"></div>

      <h4 style="font-weight:600; margin-bottom:20px;">
        🌾 Case Study 2: Priority Shipment for Industrial Operations
      </h4>

      <div class="row">
        <div class="col-md-4">
          <h6 style="color:#dc3545; font-weight:600;">❌ Challenge</h6>
          <p style="font-size:15px;">The industrial unit faced a need for immediate delivery of raw materials so the
            production could continue without any interruption.</p>
        </div>

        <div class="col-md-4">
          <h6 style="color:#007bff; font-weight:600;">⚙️ Cargo Convoy’s Solution</h6>
          <p style="font-size:15px;">
            Cargo Convoy provided priority-based services for transporting goods on time. We also optimized their
            services for routing and delivering raw materials on time. We worked with Cargo Convoy to improve their
            service of delivering goods. Moreover, our team provided them with information regarding delivery using
            real-time tracking.
          </p>
        </div>

        <div class="col-md-4">
          <h6 style="color:#28a745; font-weight:600;">✅ Results We Delivered</h6>
          <ul style="padding-left:18px; font-size:15px;">
            <li>Faster Turnaround of Shipments</li>
            <li>Reduced Downtime and Disruptions</li>
            <li>Improved Production Flow</li>
            <li>Consistent Execution</li>
          </ul>
        </div>
      </div>
      <!-- <p style="margin-top:15px;">This approach enabled the producer to meet strict transport commitments barring
        compromising cargo security.</p> -->
    </div>

  </div>
</section>


<section class="industry-faq py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="faq-title">Frequently Asked Questions</h2>
      <!-- <p class="faq-subtitle">Everything you need to know about our OTR services</p> -->
    </div>

    <div class="faq-container">
      <div class="faq-item">
        <button class="faq-question">
          1. What materials can Cargo Convoy transport?
          <span class="icon">+</span>
        </button>
        <div class="faq-answer">
          <p>Our commodities include handling coal, iron ore, aggregate, and limestone, among other mining materials.
            Our team ensures that different materials are handled with appropriate handling and transportation
            procedures from the point of pick-up to the final destination.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">
          2. Can you handle large and heavy shipments?
          <span class="icon">+</span>
        </button>
        <div class="faq-answer">
          <p>Yes, we do specialize in the transportation of bulk and heavy mining products safely. We do this by
            utilizing the right loading procedures and planning the transportation effectively.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">
          3. Do you offer urgent shipping?
          <span class="icon">+</span>
        </button>
        <div class="faq-answer">
          <p>Yes! Cargo Convoy offers priority based shipping for urgent requirements. We can expedite the shipping by
            making proper plans for routing the goods. In addition, we are constantly coordinating and supervising the
            transportation of goods so that they reach the destination as fast as possible without any delays</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">
          4. How can I track my shipment?
          <span class="icon">+</span>
        </button>
        <div class="faq-answer">
          <p>We also offer real-time tracking and regular updates, keeping you completely informed along the way. This
            enables you to track the exact location of your shipment at all times, thereby facilitating better planning
            and avoiding any untoward delays in the process.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">
          5. Do you manage long-distance transport?
          <span class="icon">+</span>
        </button>
        <div class="faq-answer">
          <p>Yes, we do. We move goods across different regions. Regardless of whether it is a short or long-distance
            haul of goods, we ensure the timely and secure transportation of goods.</p>
        </div>
      </div>


      <div class="faq-item">
        <button class="faq-question">
          6. How do you ensure timely delivery?
          <span class="icon">+</span>
        </button>
        <div class="faq-answer">
          <p>We plan the route, the time, and the communication that helps in avoiding delays in the process and ensures
            the timely delivery of your packages.</p>
        </div>
      </div>
    </div>
  </div>
</section>
<style>
  .industry-faq {
    background: #f8f9fa;
  }

  .faq-title {
    font-size: 34px;
    font-weight: 700;
  }

  .faq-subtitle {
    color: #666;
    margin-top: 10px;
  }

  .faq-container {
    max-width: 850px;
    margin: auto;
  }

  .faq-item {
    background: #fff;
    border-radius: 10px;
    margin-bottom: 15px;
    overflow: hidden;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
    transition: all 0.3s ease;
  }

  .faq-question {
    width: 100%;
    background: transparent;
    border: none;
    padding: 22px 25px;
    font-size: 17px;
    font-weight: 600;
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
  }

  .faq-question:hover {
    color: #a6ce3a;
  }

  .faq-answer {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.35s ease;
  }

  .faq-answer p {
    padding: 0 25px 25px;
    margin: 0;
    color: #555;
    line-height: 1.7;
  }

  .faq-item.active .faq-answer {
    max-height: 200px;
  }

  .icon {
    font-size: 22px;
    transition: transform 0.3s ease;
  }

  .faq-item.active .icon {
    transform: rotate(45deg);
    color: #a6ce3a;
  }

  /* 📱 Mobile */
  @media (max-width: 767px) {
    .faq-title {
      font-size: 26px;
    }

    .faq-question {
      font-size: 15px;
      padding: 18px;
    }
  }
</style>
<script>
  document.querySelectorAll(".faq-item").forEach(item => {
    item.querySelector(".faq-question").addEventListener("click", () => {
      const openItem = document.querySelector(".faq-item.active");
      if (openItem && openItem !== item) {
        openItem.classList.remove("active");
      }
      item.classList.toggle("active");
    });
  });
</script>

<?php
include('component/footer.php');?>