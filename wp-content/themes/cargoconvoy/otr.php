<?php
/**

 * Template Name: OTR
 */
include('component/header.php');?>
<style>
  /* Modern Minimalist Design */
  .service-details-wrap {
    background: linear-gradient(145deg, #ffffff 0%, #f8f9fa 100%);
    border: 1px solid #e9ecef;
    position: relative;
    overflow: hidden;
  }

  .service-details-wrap::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #007bff, #28a745, #ffc107, #dc3545);
  }

  .thumb {
    position: relative;
    margin: -1px -1px 0 -1px;
  }

  .thumb img {
    /* width: 100%;
    height: 300px; */
    object-fit: cover;
    filter: brightness(0.9);
  }

  .thumb .icon {
    position: absolute;
    bottom: 20px;
    left: 20px;
    background: rgba(0, 123, 255, 0.9);
    padding: 12px;
    border-radius: 8px;
    backdrop-filter: blur(10px);
  }

  .service-content {
    padding: 40px;
  }

  .subtitle {
    font-size: 22px;
    color: #2c3e50;
    margin: 40px 0 20px 0;
    padding-bottom: 10px;
    border-bottom: 2px solid #007bff;
    display: inline-block;
  }

  .feature-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    margin: 30px 0;
  }

  .feature-card {
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    border-left: 4px solid #a6ce3a;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
    transition: all 0.3s ease;
  }

  .feature-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
    border-left-color: #28a745;
  }

  .feature-card h5 {
    color: #565969;
    font-size: 18px;
    margin-bottom: 15px;
    font-weight: 600;
  }

  .feature-list {
    list-style: none;
    padding: 0;
  }

  .feature-list li {
    padding: 8px 0;
    position: relative;
    padding-left: 25px;
    color: #555;
    line-height: 1.6;
  }

  .feature-list li::before {
    content: '▶';
    position: absolute;
    left: 0;
    color: #007bff;
    font-size: 12px;
  }

  .info-banner {
    background: linear-gradient(135deg, #a2d51959 0%, #a6ce3a 100%);
    color: white;
    padding: 25px;
    border-radius: 12px;
    margin: 30px 0;
    text-align: center;
  }

  .stats-row {
    display: flex;
    justify-content: space-around;
    margin: 40px 0;
    text-align: center;
  }

  .stat-item {
    flex: 1;
    padding: 20px;
  }

  .stat-number {
    font-size: 32px;
    font-weight: bold;
    color: #aad143;
    display: block;
  }

  .stat-label {
    color: #6c757d;
    font-size: 14px;
    margin-top: 5px;
  }

  /* FAQ Modern Style */
  .faq-container {
    margin-top: 40px;
  }

  .faq-item {
    background: #fff;
    margin-bottom: 10px;
    border-radius: 8px;
    overflow: hidden;
    border: 1px solid #e9ecef;
  }

  .faq-question {
    width: 100%;
    padding: 20px;
    background: #f8f9fa;
    border: none;
    text-align: left;
    font-weight: 600;
    color: #2c3e50;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .faq-question:hover {
    background: #e9ecef;
  }

  .faq-answer {
    display: none;
    padding: 20px;
    background: #fff;
    color: #555;
    line-height: 1.6;
  }

  .faq-item.active .faq-answer {
    display: block;
  }

  .faq-item.active .faq-question {
    background: #b3d556;
    color: white;
  }

  .icon {
    font-size: 18px;
    transition: transform 0.3s ease;
  }

  .faq-item.active .icon {
    transform: rotate(45deg);
  }

  /* Typography */
  .service-details-wrap h2 {
    color: #2c3e50;
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 20px;
  }

  .service-details-wrap p {
    color: #555;
    line-height: 1.7;
    font-size: 16px;
  }

  .highlight-text {
    background: linear-gradient(120deg, #a8edea 0%, #fed6e3 100%);
    padding: 20px;
    border-radius: 8px;
    margin: 20px 0;
    border-left: 4px solid #17a2b8;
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
<div class="service-area pt-4 pd-bottom-120">
  <div class="container">
    <div class="row">
      <div class="col-lg-8">
        <div class="service-details-wrap">

          <div class="service-content">
            <h2>Over-the-Road (OTR) Services, Pennsylvania, USA</h2>

            <p>
              At <b>Cargo Convoy Inc.,</b> we offer <b>Over-the-Road (OTR) transportation</b> services that form the
              backbone of supply chains across the nation. From <b>Pennsylvania, USA,</b> we fasten businesses to
              cities, regions, and states with freight solutions developed on <b>security, visibility, and speed</b>.

              Whether you need full truckload (FTL), temperature-controlled shipping, less-than-truckload (LTL), or
              specialized oversized transport, Cargo Convoy makes sure that each mile of your journey is precisely
              managed.
            </p>
            <div class="info-banner">
              <h4 style="margin: 0;">🚛 Reliable Over-the-Road Transportation by Cargo Convoy</h4>
            </div>
            <div class="stats-row"
              style="display: flex; justify-content: center; gap: 40px; padding: 40px 20px; border-radius: 20px; text-align: center; flex-wrap: wrap;">

              <div class="stat-item"
                style="background: rgba(255,255,255,0.15); padding: 25px 40px; border-radius: 15px; transition: all 0.3s ease; box-shadow: 0 4px 10px rgba(0,0,0,0.1); color: #fff; cursor: pointer;">
                <span class="stat-number"
                  style="font-size: 40px; font-weight: 700; display: block; margin-bottom: 5px;">24/7</span>
                <div class="stat-label" style="font-size: 18px; letter-spacing: 0.5px;">Service Available</div>
              </div>

              <div class="stat-item"
                style="background: rgba(255,255,255,0.15); padding: 25px 40px; border-radius: 15px; transition: all 0.3s ease; box-shadow: 0 4px 10px rgba(0,0,0,0.1); color: #fff; cursor: pointer;">
                <span class="stat-number"
                  style="font-size: 40px; font-weight: 700; display: block; margin-bottom: 5px;">50+</span>
                <div class="stat-label" style="font-size: 18px; letter-spacing: 0.5px;">States Covered</div>
              </div>

              <div class="stat-item"
                style="background: rgba(255,255,255,0.15); padding: 25px 40px; border-radius: 15px; transition: all 0.3s ease; box-shadow: 0 4px 10px rgba(0,0,0,0.1); color: #fff; cursor: pointer;">
                <span class="stat-number"
                  style="font-size: 40px; font-weight: 700; display: block; margin-bottom: 5px;">99%</span>
                <div class="stat-label" style="font-size: 18px; letter-spacing: 0.5px;">On-Time Delivery</div>
              </div>

            </div>

            <script>
              document.querySelectorAll('.stat-item').forEach(item => {
                item.addEventListener('mouseover', () => item.style.transform = 'translateY(-8px)');
                item.addEventListener('mouseout', () => item.style.transform = 'translateY(0)');
              });
            </script>


            <h4 class="subtitle" style="margin-top: -8px;">What Are OTR Services?</h4>
            <p>OTR trucking is the long-distance transportation of goods by truck, encompassing routes that can cross
              states, cities, or even the entire country. It is a critical logistical pillar as it:</p>

            <div class="feature-grid">
              <div class="feature-card">
                <h5>🌐 Market Connection</h5>
                <p>Helps distribution outside of local areas by connecting the enterprises with the marketplaces.</p>
              </div>
              <div class="feature-card">
                <h5>⏰ Supply Reliability</h5>
                <p>Allowing for avoiding expensive delays by managing the reliability of supply.</p>
              </div>
              <div class="feature-card">
                <h5>🏭 Industry Support</h5>
                <p>Supports different industries, like retail, construction, e-commerce, and healthcare.</p>
              </div>
              <div class="feature-card">
                <h5>😊 Customer Satisfaction</h5>
                <p>Increases client happiness through ensuring that goods reach on schedule and in absolute condition.
                </p>
              </div>
            </div>

            <div class="highlight-text">
              <p style="margin: 0;"><strong>Pennsylvania Advantage:</strong> OTR services are important for businesses
                on Pennsylvania in the U.S. Businesses rapidly develop their operations and reach a large consumer base
                because of this location's role as a hub that connects local industries to a national network of
                logistics.</p>
            </div>

            <h4 class="subtitle">Our OTR Solutions</h4>
            <div class="feature-grid">
              <div class="feature-card">
                <h5>🚚 Full Truckload (FTL)</h5>
                <ul class="feature-list">
                  <li>Best for high-value or high-volume shipments</li>
                  <li>Dry Van, Hazmat-certified, Reefer, Flatbed options</li>
                  <li>Direct point-to-point transit with minimal handling</li>
                </ul>
              </div>
              <div class="feature-card">
                <h5>📦 Less-Than-Truckload (LTL)</h5>
                <ul class="feature-list">
                  <li>Cost-effective shared truck space</li>
                  <li>Standard, specialized, or expedited handling</li>
                  <li>Liftgate or residential delivery options</li>
                </ul>
              </div>
              <div class="feature-card">
                <h5>❄️ Temperature-Controlled</h5>
                <ul class="feature-list">
                  <li>Cold chain compliance for perishables</li>
                  <li>Constant temperature monitoring</li>
                  <li>Validated systems for product integrity</li>
                </ul>
              </div>
              <div class="feature-card">
                <h5>⚡ Expedited Services</h5>
                <ul class="feature-list">
                  <li>24/7 team drivers and dispatch</li>
                  <li>Hotshot trucking for urgent goods</li>
                  <li>Dedicated vehicles for emergency coverage</li>
                </ul>
              </div>
            </div>

            <h4 class="subtitle">Why Choose Cargo Convoy?</h4>
            <div class="feature-grid">
              <div class="feature-card">
                <h5>💻 Technology-Driven</h5>
                <ul class="feature-list">
                  <li>Real-time GPS tracking</li>
                  <li>Digital documentation access</li>
                  <li>Proactive shipment alerts</li>
                </ul>
              </div>
              <div class="feature-card">
                <h5>🛡️ Safety & Compliance</h5>
                <ul class="feature-list">
                  <li>Regular fleet maintenance</li>
                  <li>Certified professional drivers</li>
                  <li>DOT and FMCSA compliance</li>
                </ul>
              </div>
            </div>

            <h4 class="subtitle">Frequently Asked Questions</h4>
            <div class="faq-container">
              <div class="faq-item">
                <button class="faq-question">What does "over-the-road" (OTR) mean in trucking? <span
                    class="icon">+</span></button>
                <div class="faq-answer">
                  <p>OTR trucking is the practice of transporting goods across great distances over national highways.
                  </p>
                </div>
              </div>
              <div class="faq-item">
                <button class="faq-question">What is the range of OTR services? <span class="icon">+</span></button>
                <div class="faq-answer">
                  <p>Cargo Convoy guarantees to serve clients throughout the United States by covering Pennsylvania and
                    neighboring routes.</p>
                </div>
              </div>
              <div class="faq-item">
                <button class="faq-question">Is OTR economical for minor shipments? <span class="icon">+</span></button>
                <div class="faq-answer">
                  <p>Yes, Small and medium-sized enterprises can cut expenses and share truck space by using LTL
                    solutions.</p>
                </div>
              </div>
              <div class="faq-item">
                <button class="faq-question">Can I track my shipment in real time? <span class="icon">+</span></button>
                <div class="faq-answer">
                  <p>Indeed, a GPS tracking device can provide real-time visibility from the time of collection till the
                    delivery.</p>
                </div>
              </div>
            </div>

            <div class="info-banner" style="margin-top: 40px;">
              <h4>🚀 Partner With Cargo Convoy Today</h4>
              <p style="margin: 10px 0 0 0;">Ready to optimize your supply chain? <a data-toggle="modal" data-target="#quote"><span style="color: #007bff !important; font-weight: 500; text-decoration: underline !important;cursor: pointer;">Get A Quote</span></a> now to discover how our OTR services can drive your business forward.</p>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="sidebar-area">
          <div class="widget widget_catagory">
            <h4 class="widget-title">
              OUR SERVICES
              <span class="dot"></span>
            </h4>
            <ul class="catagory-items">
              <li>
                <a href="<?php echo site_url('/otr'); ?>" style="padding: 15px 10px 15px 10px;">
                  OTR SERVICES
                  <span>→</span>
                </a>
              </li>
              <li>
                <a href="<?php echo site_url('/intermodal'); ?>" style="padding: 15px 10px 15px 10px;">
                  INTERMODAL SERVICES
                  <span>→</span>
                </a>
              </li>
              <li>
                <a href="<?php echo site_url('/drayage'); ?>" style="padding: 15px 10px 15px 10px;">
                  DRAYAGE SERVICES
                  <span>→</span>
                </a>
              </li>
            </ul>
          </div>
          <div class="widget widget_support text-center mb-0"
            style="background: url('<?php echo get_template_directory_uri(); ?>/img/widget/support-bg.png')">
            <h4 class="widget-title style-white">
              24/7 ONLINE SUPPORT <span class="dot"></span>
            </h4>
            <p>
              Assertively pontificate high standards in scenarios rather than sustainable systems. Interactively
              empower.
            </p>
            <p class="contact">
              <i class="fa fa-envelope"></i>
              info@cargoconvoy.co
            </p>
            <p class="contact mb-0">
              <i class="fa fa-phone-alt"></i>
              +1 (267) 513-0604
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

  <div class="modal" id="quote">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title col-md-11"><b>Get A Quote</b></h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <form method="post" action="<?php echo esc_url($_SERVER['REQUEST_URI']); ?>">
            <div class="form-group mb-2">
              <label class="form-label" for="name">Name:</label>
              <input type="text" class="form-control" id="name" placeholder="Enter full name" name="user_name" />
            </div>
            <div class="form-group mb-2">
              <label class="form-label" for="email">Email:</label>
              <input type="email" class="form-control" id="email" placeholder="Enter email" name="user_email" />
            </div>
            <div class="form-group mb-2">
              <label class="form-label" for="phone">Phone:</label>
              <input type="number" class="form-control" id="phone" placeholder="Enter phone number" name="user_phone" />
            </div>
            <div class="form-group mb-2">
              <label class="form-label" for="message">Message:</label>
              <textarea class="form-control" placeholder="Enter message" rows="3" id="message"
                name="message"></textarea>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn"
                style="border-radius: 30px; padding: 2px 25px; color: #fff; margin-left: 28px; background: #a6ce3a;">Submit</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
<script>
  document.querySelectorAll(".faq-item").forEach(item => {
    const question = item.querySelector(".faq-question");
    question.addEventListener("click", function () {
      const isActive = item.classList.contains("active");
      document.querySelectorAll(".faq-item").forEach(el => el.classList.remove("active"));
      if (!isActive) {
        item.classList.add("active");
      }
    });
  });
</script>

<?php
include('component/footer.php');?>