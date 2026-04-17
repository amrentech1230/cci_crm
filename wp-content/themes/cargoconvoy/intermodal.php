<?php
/**

 * Template Name: Intermodal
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

  .stats-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    padding: 40px 20px;
    text-align: center;
  }

  .stat-item {
    background: rgba(255, 255, 255, 0.15);
    padding: 25px 30px;
    border-radius: 15px;
    transition: 0.3s ease;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    color: #fff;
    cursor: pointer;
  }

  .stat-item:hover {
    transform: translateY(-5px);
    background: rgba(255, 255, 255, 0.25);
  }

  .stat-number {
    font-size: 28px;
    font-weight: 700;
    display: block;
    margin-bottom: 10px;
  }

  .stat-label {
    font-size: 16px;
    line-height: 1.5;
  }

  .stats-note {
    color: #fff;
    margin-top: 20px;
    font-size: 18px;
    text-align: center;
  }

  .feature-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    padding: 20px 0;
  }

  .feature-card {
    background: rgba(255, 255, 255, 0.12);
    padding: 20px 25px;
    border-radius: 12px;
    color: #fff;
    transition: 0.3s;
  }

  .feature-card:hover {
    background: rgba(255, 255, 255, 0.22);
    transform: translateY(-5px);
  }

  .feature-card h5 {
    font-size: 20px;
    margin-bottom: 10px;
  }

  .feature-card p {
    font-size: 16px;
    line-height: 1.5;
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
            <h2>Intermodal Services Pennsylvania, USA</h2>

            <p>
              Connecting Rail, Road & Ports with Cargo Convoy
            </p>
            <p>
              In today’s fast-paced global economy, supply chains demand speed, sustainability, and efficiency.
              Traditional single-mode shipping generally falls short in balancing these objectives, which is why
              multimodal transportation has become a preferred solution for businesses across the United States.
              Intermodal services enable the smooth transportation of goods over large distances while lowering prices
              and having a smaller environmental impact by integrating the advantages of several modes, like ocean,
              rail, and truck freight.
            </p>
            <p>
              Delivering intermodal logistics solutions that connect local companies with regional, national, and
              international markets is our area of expertise at Cargo Convoy Inc., located on Pennsylvania Avenue in the
              United States. Our staff makes sure every transfer is efficient, safe, and on time, whether your cargo is
              going from truck to rail, rail to ship, or a combination of all three. Cargo Convoy uses decades of
              industry experience, sophisticated tracking, and skilled coordination to make intermodal transportation a
              growth engine for companies of all kinds.
            </p>
            <h4 class="subtitle" style="margin-top: -8px;">What Are Intermodal Services?</h4>
            <p>Moving freight using two or more modes of transportation under a single contract is known as intermodal
              services. Goods are carried using a combination of rail, ocean freight, and trucking (OTR) rather than
              just trucks or trains. Throughout the trip, containers are utilized, which removes the need for manual
              handling, cuts down on delays, and guarantees the safety of the product.</p>
            <p>Intermodal services allow companies along Pennsylvania Avenue to ship goods more reliably and affordably
              throughout the nation or even internationally. By utilizing this multimodal strategy, Cargo Convoy
              streamlines the whole logistics chain and gives businesses access to trucking capacity, port facilities,
              and nationwide rail networks.</p>
            <!-- <h4 class="subtitle" style="margin-top: -8px;">Our Intermodal Services</h4>
            <p>Cargo Convoy presents a comprehensive suite of intermodal logistics solutions to meet the diverse requirements of businesses.</p> -->
            <div class="info-banner">
              <h4 style="margin: 0;">🚛 Our Intermodal Services:</h4>
              <p>Cargo Convoy presents a comprehensive suite of intermodal logistics solutions to meet the diverse
                requirements of businesses.</p>
            </div>
            <div class="stats-row">

              <div class="stat-item">
                <span class="stat-number">Truck + Rail Services:</span>
                <div class="stat-label">
                  An ideal choice for long-distance freight. From your facility, the cargo travels via truck to the rail
                  terminal, then by train for the majority of the trip, and finally by vehicle to the destination.
                </div>
              </div>

              <div class="stat-item">
                <span class="stat-number">Truck + Ocean + Rail:</span>
                <div class="stat-label">
                  We combine trucks, rail, and ocean transportation for international shipments, guaranteeing smooth
                  container transportation from port to inland destinations.
                </div>
              </div>

              <div class="stat-item">
                <span class="stat-number">Container Drayage Services:</span>
                <div class="stat-label">
                  Efficient delivery and pickup of shipping containers between ports, warehouses, and rail yards,
                  minimising bottlenecks at important points.
                </div>
              </div>

              <div class="stat-item">
                <span class="stat-number">Temperature-Controlled Intermodal:</span>
                <div class="stat-label">
                  Perishable items can be safely transported in a variety of ways with specialized refrigerated
                  containers.
                </div>
              </div>

              <div class="stat-item">
                <span class="stat-number">Expedited Intermodal Solutions:</span>
                <div class="stat-label">
                  We provide priority intermodal services for shipments with tight deadlines, which optimize routes and
                  transfers.
                </div>
              </div>

              <div class="stat-item">
                <span class="stat-number">Customized Multimodal Solutions:</span>
                <div class="stat-label">
                  Not all shipments are the same. We provide customized intermodal strategies to meet the needs of the
                  destination, cargo type, and volume.
                </div>
              </div>

            </div>

            <p class="stats-note">
              Our team manages planning, scheduling, compliance, and execution of every service so that companies may
              concentrate on their core competencies.
            </p>


            <script>
              document.querySelectorAll('.stat-item').forEach(item => {
                item.addEventListener('mouseover', () => item.style.transform = 'translateY(-8px)');
                item.addEventListener('mouseout', () => item.style.transform = 'translateY(0)');
              });
            </script>


            <h4 class="subtitle" style="margin-top: -8px;">Why Choose Intermodal with Cargo Convoy?</h4>
            <p>While many providers are there who provide intermodal options, Cargo Convoy sets itself apart through
              visibility, integration, and customer-first service.</p>

            <div class="feature-grid">

              <div class="feature-card">
                <h5>🌐 Nationwide & Global Reach</h5>
                <p>Provide Pennsylvania Avenue companies with access to trucking routes, rail systems, and ports both
                  domestically and abroad.</p>
              </div>

              <div class="feature-card">
                <h5>💸 Reduced Costs</h5>
                <p>Compared to long-haul trucks alone, rail and marine freight are more fuel-efficient, which results in
                  savings for businesses.</p>
              </div>

              <div class="feature-card">
                <h5>🌿 Sustainability</h5>
                <p>Intermodal transportation is an environmentally beneficial logistics option due to its lower
                  emissions.</p>
              </div>

              <div class="feature-card">
                <h5>🛡️ Reduced Risk</h5>
                <p>By keeping containers sealed throughout transit, cargo handling and damage risks are decreased.</p>
              </div>

              <div class="feature-card">
                <h5>📡 Real-Time Tracking</h5>
                <p>Regardless of the number of modes involved, advanced technology offers full shipment visibility.</p>
              </div>

              <div class="feature-card">
                <h5>🔁 Smooth Transfers</h5>
                <p>To avoid misunderstandings and delays, our logistics experts plan every handoff between truck, rail,
                  and ocean.</p>
              </div>

              <div class="feature-card">
                <h5>📦 Scalability</h5>
                <p>Small, medium, and large organizations can profit from flexible alternatives without going over
                  budget.</p>
              </div>

            </div>


            <div class="highlight-text">
              <p style="margin: 0;">With the help of our modern fleet and wide network of partners, Cargo Convoy makes
                sure intermodal shipments move smoothly.</p>
            </div>

            <h4 class="subtitle">Industries Benefiting from Intermodal</h4>
            <p>Many sectors that need long-distance reach and efficiency depend on intermodal services.</p>
            <ul>
              <li>E-commerce and retail: The quick flow of consumer goods from producers to warehouses.</li>
              <li>Automobiles: Dependable shipping of components and whole automobiles between states and nations.</li>
              <li>Food and Drink: Perishables are protected throughout lengthy transportation trips using refrigerated
                intermodal alternatives.</li>
              <li>Pharmaceuticals and healthcare: Compliance is guaranteed by safe, temperature-controlled containers.
              </li>
              <li>Construction and Heavy Industry: Carefully managed bulk materials and large freight.</li>
            </ul>
            <p>Due to its proximity to ports, highways, and rail yards, Pennsylvania Avenue allows local companies to
              readily utilize intermodal solutions to expand their distribution footprint.</p>

            <h4 class="subtitle">Business Benefits of Intermodal</h4>
            <p>By using Cargo Convoy's intermodal services, businesses can reap measurable benefits:</p>
            <ul>
              <li>Cost-effectiveness: Long-haul trucking is more expensive than rail and ocean transportation.</li>
              <li>Lower Fuel Costs: Intermodal transportation uses less fuel, which results in savings and environmental
                compliance.</li>
              <li>Increased Supply Chain Resilience: Having a variety of transportation choices reduces the risk of fuel
                price increases, traffic jams, or driver shortages.</li>
              <li>Access Nationwide & Worldwide: Expand your market reach much beyond Pennsylvania Avenue without
                drastically raising prices.</li>
              <li>On-Time Delivery: Efficient use of all transportation means is ensured by well-planned timetables.
              </li>
              <li>Customer satisfaction: Businesses are able to uphold their service pledges and brand loyalty through
                dependable deliveries.</li>
            </ul>
            <p>For businesses trying to cut costs, boost operations, and preserve sustainability, intermodal logistics
              is a smart investment.</p>

            <h4 class="subtitle">Frequently Asked Questions</h4>
            <div class="faq-container">
              <div class="faq-item">
                <button class="faq-question">What is the main advantage of intermodal shipping? <span
                    class="icon">+</span></button>
                <div class="faq-answer">
                  <p>Intermodal combines multiple transport modes to provide lower costs, increased efficiency, and
                    greater reach compared to using trucks alone.</p>
                </div>
              </div>
              <div class="faq-item">
                <button class="faq-question">Is intermodal suitable for small businesses? <span
                    class="icon">+</span></button>
                <div class="faq-answer">
                  <p>Yes. Cargo Convoy offers flexible intermodal solutions such as LTL + rail, which allow SMEs to
                    benefit from cost savings without needing high cargo volumes.</p>
                </div>
              </div>
              <div class="faq-item">
                <button class="faq-question">Can intermodal handle refrigerated cargo? <span
                    class="icon">+</span></button>
                <div class="faq-answer">
                  <p>Absolutely. We provide refrigerated containers for temperature-sensitive goods across all modes.
                  </p>
                </div>
              </div>
              <div class="faq-item">
                <button class="faq-question">How secure is intermodal shipping? <span class="icon">+</span></button>
                <div class="faq-answer">
                  <p>Containers remain sealed from origin to destination, minimizing handling and risks of theft or
                    damage.</p>
                </div>
              </div>
              <div class="faq-item">
                <button class="faq-question">Do intermodal shipments take longer than trucking? <span class="icon">+</span></button>
                <div class="faq-answer">
                  <p>Not necessarily. In many cases, intermodal is faster because trains and ships avoid road congestion. Plus, expedited services are available.</p>
                </div>
              </div>
            </div>

            <div class="info-banner" style="margin-top: 40px;">
              <h4>🚀 Partner with Cargo Convoy Today</h4>
              <p style="margin: 10px 0 0 0;">At Cargo Convoy Inc., we consider multimodal transportation to be a strategy for more intelligent supply chains rather than merely a service. Businesses on Pennsylvania Avenue, USA, can depend on us for economical, environmentally friendly, and effective logistics because of our experience integrating rail, road, and maritime freight.<a data-toggle="modal"
                  data-target="#quote"><span style="color: #007bff !important; font-weight: 500; text-decoration: underline !important;cursor: pointer;">Get
                    A Quote</span></a> Cargo Convoy's intermodal solutions offer the flexibility and dependability your company need, regardless of whether you are a huge organization overseeing countrywide distribution or a small business trying to cut shipping expenses. Get in touch with Cargo Convoy right now to find out how our intermodal services can boost supply chain performance, lower expenses, and open up new business opportunities.</p>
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
            <textarea class="form-control" placeholder="Enter message" rows="3" id="message" name="message"></textarea>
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