<?php
/**

 * Template Name: Car Parts Shipping & Automotive Logistics Services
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
            Car Parts Shipping & Automotive Logistics Services
          </h1>

          <ul class="breadcrumb-list">
            <li>
              <a href="<?php echo site_url('/'); ?>">Home</a>
            </li>
            <li>
              Car Parts Shipping & Automotive Logistics Services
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
        <h2>Secure & Timely Shipping for the Automotive Industry</h2>
        <p>Car parts shipping needs careful planning, secure handling, and dependable delivery schedules. From small
          spare parts and aftermarket accessories to heavy engines and transmission systems, automotive components must
          move safely and reach their destination without delays. At Cargo Convoy, we offer organized logistics
          solutions aimed at helping manufacturers, suppliers, distributors, and automotive companies with seamless and
          efficient transportation.</p>
        <p>Our logistics strategy is centered on the coordination of secure packaging, routing, and real-time tracking
          of shipments. We understand that even a small delay in the delivery of car parts can significantly affect the
          production, repair, or dealership activities. This is why we make sure our transport schedules line up with
          your timeline so everything runs smoothly.</p>
      </div>
      <div class="col-lg-6">
        <img src="https://cargoconvoy.co/wp-content/uploads/2026/03/pexels-simon-r-minshall-1673444001-28438355-scaled.jpg"
          alt="Agricultural Logistics" class="img-fluid rounded">
      </div>
    </div>
  </div>
</section>

<section class="industry-services bg-light py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2>Our Car Parts Shipping Capabilities</h2>
      <!-- <p>Cargo Convoy affords a huge variety of agricultural transport options for outstanding product instructions and transportation requirements.</p> -->
    </div>
    <div class="row gy-4">

      <div class="col-md-3">
        <div class="industry-card">
          <i class="fa-solid fa-gears"></i>
          <h4>Spare Parts & Aftermarket Components</h4>
          <p style="font-size: 15px;">
            We handle the transportation of packaged spare parts, filters, brake systems,
            suspension parts, lights, and accessories with organized loading and secure transit processes.
          </p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="industry-card">
          <i class="fa-solid fa-gears"></i>
          <h4>Engine & Transmission Shipping</h4>
          <p style="font-size: 15px;">
            Heavy and high-value components like engines, gearboxes, and transmission systems
            require careful handling and stable transportation.
          </p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="industry-card">
          <i class="fa-solid fa-industry"></i>
          <h4>OEM & Manufacturing Supply Logistics</h4>
          <p style="font-size: 15px;">
            We support automotive manufacturers and suppliers by managing the movement of
            components between production facilities, warehouses, and assembly plants.
          </p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="industry-card">
          <i class="fa-solid fa-truck"></i>
          <h4>Bulk Car Parts Delivery</h4>
          <p style="font-size: 15px;">
            We handle large shipments of car parts packed in bulk or placed securely on pallets
            ensuring safe and timely delivery.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="industry-why py-5">
  <div class="container">
    <div class="row align-items-center gy-4">
      <div class="col-lg-6">
        <img src="https://cargoconvoy.co/wp-content/uploads/2026/03/pexels-pixabay-163726-scaled.jpg"
          class="img-fluid rounded" alt="Why Choose Cargo Convoy">
      </div>
      <div class="col-lg-6">
        <h2>Why Automotive Businesses Choose Cargo Convoy</h2>
        <p>The automotive supply chains need to be accurate and reliable. We at Cargo Convoy make sure we meet these
          requirements by ensuring:</p>
        <ul class="industry-list">
          <li>✔ We plan transport to arrive just when it’s needed</li>
          <li>✔ Securely handle the fragile and heavy components</li>
          <li>✔ Work with dependable carriers to ensure everything is dispatched on time</li>
          <li>✔ You can easily see where your shipment is in real time</li>
          <li>✔ We are flexible to take care of both regular and urgent shipments</li>
        </ul>
        <p>Our team is in close contact with the clients to understand their needs more carefully so that we can develop
          transportation plans for them accordingly. This will not only help us reduce delays but also ensure the
          continuity of supplies.</p>
      </div>
    </div>
  </div>
</section>

<section class="industry-cta">
  <div class="container text-center">
    <h2>Need Fast and Reliable Car Parts Shipping?</h2>
    <p>We at Cargo Convoy deliver your automotive components safely, on time, and without hassle.</p>
    <a href="<?php echo site_url('/contact'); ?>" class="btn btn-primary">
      Request a Quote
    </a>
  </div>
</section>

<section class="industry-related py-5 bg-light" style="background:#f8f9fa; padding:60px 0;">
  <div class="container">

    <div style="text-align:center; margin-bottom:45px;">
      <h2 style="font-weight:700; margin-bottom:10px;">Industries We Serve</h2>
      <p style="color:#6c757d; max-width:650px; margin:auto;">In addition to the delivery of Car Parts Shipping, Cargo
        Convoy also provides tailored services to other various industries, such as:</p>
    </div>

    <!-- GAP CONTROL HERE -->
    <div class="row" style="row-gap:30px;">

      <!-- CARD -->
      <div class="col-lg-3 col-md-4 col-6" style="padding:12px;">
        <div style="background:#fff; padding:25px 15px; text-align:center; border-radius:12px;
                    box-shadow:0 6px 14px rgba(0,0,0,0.08); height:100%;">
          <div style="font-size:32px; margin-bottom:12px;">🌾</div>
          <h6 style="margin:0; font-weight:600;">Agricultural Shipping Products</h6>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-6" style="padding:12px;">
        <div style="background:#fff; padding:25px 15px; text-align:center; border-radius:12px;
                    box-shadow:0 6px 14px rgba(0,0,0,0.08); height:100%;">
          <div style="font-size:32px; margin-bottom:12px;">⛏️</div>
          <h6 style="margin:0; font-weight:600;">Mining and Mineral Shipping</h6>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-6" style="padding:12px;">
        <div style="background:#fff; padding:25px 15px; text-align:center; border-radius:12px;
                    box-shadow:0 6px 14px rgba(0,0,0,0.08); height:100%;">
          <div style="font-size:32px; margin-bottom:12px;">🚗</div>
          <h6 style="margin:0; font-weight:600;">Car Parts Shipping</h6>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-6" style="padding:12px;">
        <div style="background:#fff; padding:25px 15px; text-align:center; border-radius:12px;
                    box-shadow:0 6px 14px rgba(0,0,0,0.08); height:100%;">
          <div style="font-size:32px; margin-bottom:12px;">👗</div>
          <h6 style="margin:0; font-weight:600;">Fashion & Lifestyle</h6>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-6" style="padding:12px;">
        <div style="background:#fff; padding:25px 15px; text-align:center; border-radius:12px;
                    box-shadow:0 6px 14px rgba(0,0,0,0.08); height:100%;">
          <div style="font-size:32px; margin-bottom:12px;">🏗️</div>
          <h6 style="margin:0; font-weight:600;">Steel & Metals Supply</h6>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-6" style="padding:12px;">
        <div style="background:#fff; padding:25px 15px; text-align:center; border-radius:12px;
                    box-shadow:0 6px 14px rgba(0,0,0,0.08); height:100%;">
          <div style="font-size:32px; margin-bottom:12px;">🍔</div>
          <h6 style="margin:0; font-weight:600;">Food and Beverage Logistics</h6>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-6" style="padding:12px;">
        <div style="background:#fff; padding:25px 15px; text-align:center; border-radius:12px;
                    box-shadow:0 6px 14px rgba(0,0,0,0.08); height:100%;">
          <div style="font-size:32px; margin-bottom:12px;">💻</div>
          <h6 style="margin:0; font-weight:600;">Electronic Industry</h6>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-6" style="padding:12px;">
        <div style="background:#fff; padding:25px 15px; text-align:center; border-radius:12px;
                    box-shadow:0 6px 14px rgba(0,0,0,0.08); height:100%;">
          <div style="font-size:32px; margin-bottom:12px;">🛍️</div>
          <h6 style="margin:0; font-weight:600;">Retail Shipping</h6>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-6" style="padding:12px;">
        <div style="background:#fff; padding:25px 15px; text-align:center; border-radius:12px;
                    box-shadow:0 6px 14px rgba(0,0,0,0.08); height:100%;">
          <div style="font-size:32px; margin-bottom:12px;">🚜</div>
          <h6 style="margin:0; font-weight:600;">Heavy Equipment & Machinery</h6>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-6" style="padding:12px;">
        <div style="background:#fff; padding:25px 15px; text-align:center; border-radius:12px;
                    box-shadow:0 6px 14px rgba(0,0,0,0.08); height:100%;">
          <div style="font-size:32px; margin-bottom:12px;">🚚</div>
          <h6 style="margin:0; font-weight:600;">Automotive Logistics</h6>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-6" style="padding:12px;">
        <div style="background:#fff; padding:25px 15px; text-align:center; border-radius:12px;
                    box-shadow:0 6px 14px rgba(0,0,0,0.08); height:100%;">
          <div style="font-size:32px; margin-bottom:12px;">🏭</div>
          <h6 style="margin:0; font-weight:600;">Manufacturing Logistics Services</h6>
        </div>
      </div>
      <p>Our experience with other industries has enabled us to leverage proven shipping methods so we can deliver the
        automotive parts more securely and in a timely manner. </p>
    </div>
  </div>
</section>




<section class="industry-compliance bg-light py-5">
  <div class="container">
    <div class="row align-items-center gy-4">
      <div class="col-lg-6">
        <h2>Compliance & Secure Handling</h2>
        <p>Automotive parts are not only fragile, but they are also expensive and heavy. Therefore, it’s important to
          carefully plan to handle the transportation safely. We ensure that we provide the services securely by
          ensuring the following:</p>
        <ul class="industry-list">
          <li>✔ By following proper handling procedures</li>
          <li>✔ By using proper loading and unloading procedures</li>
          <li>✔ Via working with only trusted carriers</li>
          <li>✔ Plan and coordinate properly to keep them safe</li>
        </ul>
        <p>We ensure the above best practices are properly followed to reduce risks in transportation. Following these,
          also make sure the shipment stays safe from its pickup to the final delivery.</p>
      </div>
      <div class="col-lg-6">
        <img src="https://cargoconvoy.co/wp-content/uploads/2026/03/pexels-pixabay-60504-scaled.jpg"
          class="img-fluid rounded">
      </div>
    </div>
  </div>
</section>

<section class="industry-tech py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2>Technology & Shipment Visibility</h2>
      <p style="font-size: 15px;">Automotive logistics today need to be transparent and provide real-time updates. This
        is why, at Cargo Convoy, we employ tracking systems that ensure your cargo is always traceable.</p>
    </div>

    <div class="row gy-4">
      <div class="col-md-4">
        <div class="industry-card">
          <i class="fa fa-map-marker"></i>
          <h4>Real-Time Tracking</h4>
          <p style="font-size: 15px;">Assists you in knowing the exact location of your cargo</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="industry-card">
          <i class="fa fa-thermometer-half"></i>
          <h4>Performance Insights</h4>
          <p style="font-size: 15px;">Employ data analysis to plan for efficient delivery</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="industry-card">
          <i class="fa fa-bar-chart"></i>
          <h4>Proactive Communication</h4>
          <p style="font-size: 15px;">Assists you in getting instant updates in case there are any changes along the way
          </p>
        </div>
      </div>
      <div class="row mt-4">
        <div class="col-12 text-center">
          <p style="font-size:15px;">These attributes not only assist automotive companies in planning their inventory
            in a more efficient manner but also assist them in managing and maintaining their workshops and timelines.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="industry-challenges bg-light py-5">
  <div class="container">

    <div class="text-center mb-4">
      <h2 class="fw-bold">Challenges We Help Solve</h2>
      <p class="text-muted mt-2">
        There are also some challenges associated with the transportation of car parts. Our team at Cargo Convoy deals
        with the following important challenges related to logistics:
      </p>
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
            <td>❌ Delays that impact production or repairs</td>
            <td>✅ We optimize routes and schedules to deliver the services on time</td>
          </tr>
          <tr>
            <td>❌ Risk of damage to fragile or heavy parts</td>
            <td>✅ We optimize handling processes for safe and secure shipments</td>
          </tr>
          <tr>
            <td>❌ Complicated coordination between suppliers and distributors</td>
            <td>✅ We optimize tracking and communication to deliver real-time updates</td>
          </tr>
        </tbody>
      </table>
    </div>
    <!-- <p class="text-center">Our proactive approach can manage supply chain stability and reduce disruptions.</p> -->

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
        🚚 Case Study 1: Supporting an Automotive Parts Distributor
      </h4>

      <div class="row">
        <div class="col-md-4">
          <h6 style="color:#dc3545; font-weight:600;">❌ Challenge</h6>
          <p style="font-size:15px;">
            A regional automotive parts distributor faced delays in bulk shipments to dealerships, causing inventory
            shortages and customer dissatisfaction.
          </p>
        </div>

        <div class="col-md-4">
          <h6 style="color:#007bff; font-weight:600;">⚙️ Cargo Convoy’s Solution</h6>
          <p style="font-size:15px;">
            Cargo Convoy implemented a structured dispatch schedule with optimized routing and improved shipment
            tracking. Bulk orders were organized with proper palletization and coordinated delivery windows.
          </p>
        </div>

        <div class="col-md-4">
          <h6 style="color:#28a745; font-weight:600;">✅ Results We Delivered</h6>
          <ul style="padding-left:18px; font-size:15px;">
            <li>Improved on-time delivery performance</li>
            <li>Reduced inventory shortages</li>
            <li>Better coordination between warehouses and dealerships</li>
            <li>Increased supply chain reliability</li>
          </ul>
        </div>
      </div>
      <!-- 
      <p style="margin-top:15px;">
        Cargo Convoy’s reply helped stabilize the distributor’s supply chain whilst defending product freshness from pickup to the remaining delivery.
      </p> -->

    </div>

    <!-- CASE STUDY 2 -->
    <div style="background:#ffffff; border-radius:15px; padding:35px; 
                box-shadow:0 15px 40px rgba(0,0,0,0.06); position:relative; overflow:hidden;">

      <!-- Left Accent Border -->
      <div style="position:absolute; left:0; top:0; bottom:0; width:6px; background:#ffc107;"></div>

      <h4 style="font-weight:600; margin-bottom:20px;">
        🌾 Case Study 2: Urgent Engine Delivery for a Repair Network
      </h4>

      <div class="row">
        <div class="col-md-4">
          <h6 style="color:#dc3545; font-weight:600;">❌ Challenge</h6>
          <p style="font-size:15px;">
            A vehicle repair network required urgent transportation of engines to multiple workshop locations. Delays
            could have extended vehicle downtime and impacted customer service.
          </p>
        </div>

        <div class="col-md-4">
          <h6 style="color:#007bff; font-weight:600;">⚙️ Cargo Convoy’s Solution</h6>
          <p style="font-size:15px;">
            Our team at Cargo Convoy arranged urgent shipments so that they could be transported faster and more
            efficiently. A special team coordinated all of this and provided live updates on tracking. The dispatch
            teams were in constant contact with each other to ensure that all transitions went smoothly.
          </p>
        </div>

        <div class="col-md-4">
          <h6 style="color:#28a745; font-weight:600;">✅ Results We Delivered</h6>
          <ul style="padding-left:18px; font-size:15px;">
            <li>Delivered shipments faster to reduce overall turnaround time.</li>
            <li>Reduced the vehicle downtime</li>
            <li>We improved the overall workshop efficiency to manage the tasks better</li>
            <li>Provided more reliable service by keeping deliveries on time</li>
          </ul>
        </div>
      </div>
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
          1. What types of car parts can Cargo Convoy handle?
          <span class="icon">+</span>
        </button>
        <div class="faq-answer">
          <p>We deal with everything from transporting spare parts, engines, transmissions, accessories, OEM parts, to
            large bulk automotive shipments. While delivering, we also ensure that they are delivered safely and on
            time.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">
          2. Can you manage heavy automotive components?
          <span class="icon">+</span>
        </button>
        <div class="faq-answer">
          <p>Yes, we do manage and coordinate the handling and transportation of heavy automotive parts. At the same
            time, we also make sure that nothing gets damaged while moving it from the pickup to its final delivery.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">
          3. Do you provide urgent delivery options?
          <span class="icon">+</span>
        </button>
        <div class="faq-answer">
          <p>Yes, for components that must be delivered within specific periods, we provide priority-based services.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">
          4. How do you ensure shipment visibility?
          <span class="icon">+</span>
        </button>
        <div class="faq-answer">
          <p>With our real-time tracking abilities and communication, we offer complete transparency from the time of
            pickup to the final delivery.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">
          5. Do you support nationwide distribution?
          <span class="icon">+</span>
        </button>
        <div class="faq-answer">
          <p>Yes, our logistics network does provide dependable domestic transportation in several different areas.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">
          6. How can delivery delays be prevented?
          <span class="icon">+</span>
        </button>
        <div class="faq-answer">
          <p>To ensure that the products are delivered on time, we optimize routes and make sure clear communication is
            maintained throughout the delivery process.</p>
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