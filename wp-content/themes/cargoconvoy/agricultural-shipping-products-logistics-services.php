<?php
/**

 * Template Name: Agricultural Shipping Products Logistics Services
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
            Agricultural Shipping Services
          </h1>

          <ul class="breadcrumb-list">
            <li>
              <a href="<?php echo site_url('/'); ?>">Home</a>
            </li>
            <li>
              Agricultural Shipping Services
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
        <h2>Agricultural Logistics Solutions</h2>
        <p>
          Agriculture depends upon timing, care, and consistency. From harvest to distribution, even a small disruption
          in transportation can lead to product loss, reduced quality, or not noted market opportunities. Cargo Convoy
          gives agricultural logistics preferences developed to inform the fast-moving and sensitive nature of
          agricultural supply chains.
        </p>
        <p>
          Our logistics method focuses on transferring agricultural merchandise efficiently while defending freshness,
          quality, and compliance requirements. We work with growers, cooperatives, exporters, processors, and
          distributors to lay out transportation strategies that adapt to seasonal demand, variable volumes, and
          product-specific management needs. Whethertransportingt domestically or over long distances, Cargo Convoy
          ensures agricultural cargo reaches its destination in the most thrilling condition.
        </p>
        <p>
          By combining expert logistics coordination with a dependable organisation network, we help agricultural
          companies preserve continuity, prevent risk, and operate with confidence.
        </p>
      </div>
      <div class="col-lg-6">
        <img src="https://cargoconvoy.co/wp-content/uploads/2026/03/pexels-bam-sutejo-124356732-10016016-scaled.jpg"
          alt="Agricultural Logistics" class="img-fluid rounded">
      </div>
    </div>
  </div>
</section>

<section class="industry-services bg-light py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2>Our Agricultural Shipping Services</h2>
      <p>Cargo Convoy affords a huge variety of agricultural transport options for outstanding product instructions and
        transportation requirements.</p>
    </div>

    <div class="row gy-4">
      <div class="col-md-3">
        <div class="industry-card">
          <i class="fa fa-seedling"></i> <!-- grains / agriculture -->
          <h4>Dry & Bulk Agricultural Commodities</h4>
          <p style="font-size: 15px;">Secure and wonderful transport preferences for grains, seeds, and bulk
            agricultural commodities.</p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="industry-card">
          <i class="fa fa-globe"></i> <!-- export / international -->
          <h4>Export & Cross-Border Agriculture Logistics</h4>
          <p style="font-size: 15px;">Seamless cross-border agricultural logistics focuses on positive compliance,
            self-assurance, and continuity in this world trade.</p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="industry-card">
          <i class="fa fa-apple-alt"></i> <!-- fresh produce -->
          <h4>Fresh & Perishable Produce Transport</h4>
          <p style="font-size: 15px;">Temperature-controlled logistics that preserve the glowing produce farm-fresh till
            delivery.</p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="industry-card">
          <i class="fa fa-tractor"></i> <!-- farming supplies -->
          <h4>Agricultural Inputs & Supplies</h4>
          <p style="font-size: 15px;">Dependable and timely transport of fundamental agricultural inputs that keeps the
            farms running.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="industry-why py-5">
  <div class="container">
    <div class="row align-items-center gy-4">
      <div class="col-lg-6">
        <img src="https://cargoconvoy.co/wp-content/uploads/2026/03/pexels-chanaka-906494-scaled.jpg"
          class="img-fluid rounded" alt="Why Choose Cargo Convoy">
      </div>
      <div class="col-lg-6">
        <h2>Why Choose Cargo Convoy?</h2>
        <p>Agricultural logistics need more than just a basic freight movement. Cargo Convoy stands apart through its
          ability to manage complexity while delivering reliable results.</p>
        <ul class="industry-list">
          <li>✔ Industry-focused logistics planning</li>
          <li>✔ Transparent communication throughout transit</li>
          <li>✔ Support for bulk and temperature-sensitive shipments</li>
          <li>✔ Flexible solutions for seasonal demand</li>
          <li>✔ Reliable access to experienced carriers</li>
        </ul>
        <p>We approach agricultural shipment with attention to detail, ensuring the right timelines, equipment, and
          routes are aligned with need of the product.</p>
      </div>
    </div>
  </div>
</section>

<section class="industry-cta">
  <div class="container text-center">
    <h2>Looking for Reliable Agricultural Logistics?</h2>
    <p>From seasonal peaks to everyday deliveries, we keep your agricultural supply chain moving.</p>
    <a href="<?php echo site_url('/contact'); ?>" class="btn btn-primary">
      Request a Quote
    </a>
  </div>
</section>

<section class="industry-related py-5 bg-light" style="background:#f8f9fa; padding:60px 0;">
  <div class="container">
    
    <div style="text-align:center; margin-bottom:45px;">
      <h2 style="font-weight:700; margin-bottom:10px;">Industries We Serve</h2>
      <p style="color:#6c757d; max-width:650px; margin:auto;">
        While agriculture is a key focus, Cargo Convoy supports different industries with specialized logistics services
      </p>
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

    </div>
  </div>
</section>




<section class="industry-compliance bg-light py-5">
  <div class="container">
    <div class="row align-items-center gy-4">
      <div class="col-lg-6">
        <h2>Compliance & Safety Standards</h2>
        <p>
          Safety and compliance are required for agricultural transportation. Cargo Convoy handles this dynamic beneath some strict guidelines to make sure regulatory adherence and product integrity of logistics.
        </p>
        <ul class="industry-list">
          <li>✔ Reliable temperature-critical goods handling chains</li>
          <li>✔ Licensed and insured partnerships with the carrier</li>
          <li>✔ Strong safety controls to protect the integrity of cargo</li>
          <li>✔ Shipping processes- FDA and USDA</li>
        </ul>
        <p>Our dedication is to support long-term reliability of the supply chain, protects quality of the product, and ensure compliance, which reduces risk.</p>
      </div>
      <div class="col-lg-6">
        <img src="https://cargoconvoy.co/wp-content/uploads/2026/03/pexels-samuel-wolfl-628277-1427541-scaled.jpg"
          class="img-fluid rounded">
      </div>
    </div>
  </div>
</section>

<section class="industry-tech py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2>Advanced Technology & Tracking</h2>
      <p style="font-size: 15px;">Visibility and control are vital for modern agricultural logistics. Cargo Convoy uses different technological dynamic for carry forward transparency in shipment.</p>
    </div>

    <div class="row gy-4">
      <div class="col-md-4">
        <div class="industry-card">
          <i class="fa fa-map-marker"></i>
          <h4>Real-Time Location Tracking</h4>
          <p style="font-size: 15px;">Help you to know about your shipment at each stage with proactive updates and live tracking.</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="industry-card">
          <i class="fa fa-thermometer-half"></i>
          <h4>Environmental Monitoring</h4>
          <p style="font-size: 15px;">Temperature and condition monitoring tools allows to protect sensitive and perishable agricultural products.</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="industry-card">
          <i class="fa fa-bar-chart"></i>
          <h4>Operational Insights</h4>
          <p style="font-size: 15px;">Data on shipment and performance tracking dynamics help in smarter planning, reducing delays, and also in improved efficiency.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="industry-challenges bg-light py-5">
  <div class="container">
    
    <div class="text-center mb-4">
      <h2 class="fw-bold">Challenges We Solve</h2>
      <p class="text-muted mt-2">
        Agricultural logistics offers unique operational challenges. Cargo Convoy is built to address them more effectively.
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
            <td>❌ Inconsistent transit conditions</td>
            <td>✅ Optimized routing and scheduling</td>
          </tr>
          <tr>
            <td>❌ Documentation and regulatory delays</td>
            <td>✅ Controlled transport environments</td>
          </tr>
          <tr>
            <td>❌ Short shelf life and perishability</td>
            <td>✅ End-to-end logistics coordination</td>
          </tr>
        </tbody>
      </table>
    </div>
    <p class="text-center">Our proactive approach can manage supply chain stability and reduce disruptions.</p>

  </div>
</section>


<section style="background-color:#fff; padding:70px 0;">
  <div class="container">

    <div style="text-align:center; margin-bottom:50px;">
      <h2 style="font-weight:700; font-size:34px;">Case Studies</h2>
      <p style="color:#6c757d; max-width:700px; margin:auto;">
        Real-world logistics solutions delivering measurable results.
      </p>
    </div>

    <!-- CASE STUDY 1 -->
    <div style="background:#ffffff; border-radius:15px; padding:35px; margin-bottom:40px; 
                box-shadow:0 15px 40px rgba(0,0,0,0.06); position:relative; overflow:hidden;">

      <!-- Left Accent Border -->
      <div style="position:absolute; left:0; top:0; bottom:0; width:6px; background:#28a745;"></div>

      <h4 style="font-weight:600; margin-bottom:20px;">
        🚚 Case Study 1: Reducing Spoilage for a Fresh Produce Distributor
      </h4>

      <div class="row">
        <div class="col-md-4">
          <h6 style="color:#dc3545; font-weight:600;">❌ Challenge</h6>
          <p style="font-size:15px;">
            A mid-sized produce distributor serves grocery chains in different places, confronted with normal spoilage troubles in the long-haul transportation. Delays, inconsistent temperature control, and a lack of cargo visibility have been impacting product and consumer satisfaction.
          </p>
        </div>

        <div class="col-md-4">
          <h6 style="color:#007bff; font-weight:600;">⚙️ Cargo Convoy’s Solution</h6>
          <p style="font-size:15px;">
            Cargo Convoy redesigned the distributor’s logistics waft via coordinating temperature-controlled transportation and optimizing transit routes to limit transport time. Real-time cargo monitoring was once as quick as possible, enabling proactive verbal alerts and quicker response to potential delays.
          </p>
        </div>

        <div class="col-md-4">
          <h6 style="color:#28a745; font-weight:600;">✅ Results</h6>
          <ul style="padding-left:18px; font-size:15px;">
            <li>Significantly reduced charge in spoilage during transit</li>
            <li>Improved on-time transport performance</li>
            <li>Greater self-assurance from retail partners</li>
            <li>Better stock planning due to dependable transport schedules</li>
          </ul>
        </div>
      </div>

      <p style="margin-top:15px;">
        Cargo Convoy’s reply helped stabilize the distributor’s supply chain whilst defending product freshness from pickup to the remaining delivery.
      </p>

    </div>

    <!-- CASE STUDY 2 -->
    <div style="background:#ffffff; border-radius:15px; padding:35px; 
                box-shadow:0 15px 40px rgba(0,0,0,0.06); position:relative; overflow:hidden;">

      <!-- Left Accent Border -->
      <div style="position:absolute; left:0; top:0; bottom:0; width:6px; background:#ffc107;"></div>

      <h4 style="font-weight:600; margin-bottom:20px;">
        🌾 Case Study 2: Supporting Seasonal Grain Transport for a Farming Cooperative
      </h4>

      <div class="row">
        <div class="col-md-4">
          <h6 style="color:#dc3545; font-weight:600;">❌ Challenge</h6>
          <p style="font-size:15px;">
            A regional farming cooperative required bulk transportation for harvested grains throughout the pinnacle season. The undertaking was once as soon as as quickly as managing giant cargo volumes indoors a rapid timeframe whilst heading off congestion, delays, and storage overflow at series points.
          </p>
        </div>

        <div class="col-md-4">
          <h6 style="color:#007bff; font-weight:600;">⚙️ Cargo Convoy’s Solution</h6>
          <p style="font-size:15px;">
            Cargo Convoy coordinated a scalable transportation sketch that aligned company availability with harvest schedules. Bulk transport gear used to be secured in advance, and shipments have been staggered to maintain simple go with the drift from farms to processing facilities.
          </p>
        </div>

        <div class="col-md-4">
          <h6 style="color:#28a745; font-weight:600;">✅ Results</h6>
          <ul style="padding-left:18px; font-size:15px;">
            <li>Timely motion of harvested grain in the path of the pinnacle season</li>
            <li>Reduced storage stress at series sites</li>
            <li>Improved coordination between farmers and processors</li>
            <li>No crucial delays despite high-volume demand</li>
          </ul>
        </div>
      </div>

      <p style="margin-top:15px;">
        This approach allowed the cooperative to go productively while maintaining operational control for the size of fundamental harvest periods.
      </p>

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
          What agricultural products does Cargo Convoy ship?
          <span class="icon">+</span>
        </button>
        <div class="faq-answer">
          <p>We handle fresh produce like fruits, and vegartable,  grains,  seeds, fertilizers, other agricultural goods, and animal feed.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">
          Do you provide shipment tracking?
          <span class="icon">+</span>
        </button>
        <div class="faq-answer">
          <p>Yes, we provide real-time shipment tracking throughout transit.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">
          Is Cargo Convoy equipped for international agricultural logistics?
          <span class="icon">+</span>
        </button>
        <div class="faq-answer">
          <p>Yes, we support international agricultural shipments with structured freight planning, regulatory documentation assistance, and cross-border carrier coordination.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">
          Can Cargo Convoy manage seasonal shipping demand?
          <span class="icon">+</span>
        </button>
        <div class="faq-answer">
          <p>Yes, Cargo Convoy can manage seasonal harvesting schedules with volume fluctuations.</p>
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