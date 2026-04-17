<?php include('component/header.php'); ?>
<style>
  .step {
    box-shadow: 0 4px 8px 0 rgb(0 0 0 / 12%), 0 6px 20px 0 rgb(0 0 0 / 9%);
    padding: 20px 30px;
    margin-bottom: 16px;
    border-radius: 13px;
}
form#creditForm {
    border: 1px solid #ccc;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    margin-top: 20px;
}
</style>
<div class="container">
  <div class="row">
    <div class="col-lg-12">
      <form id="creditForm" method="post">

        <!-- STEP 1 -->
        <div class="step">
          <h3>General Information</h3>
          <div class="row">
            <div class="col-md-3">
              <label>Company Name:</label>
              <input type="text" name="company_name" class="form-control">
            </div>
            <div class="col-md-3">
              <label>Date:</label>
              <input type="date" name="date" class="form-control datePicker">
            </div>
            <div class="col-md-3">
              <label>Address:</label>
              <input type="text" name="address" class="form-control">
            </div>
            <div class="col-md-3">
              <label>Tel #:</label>
              <input type="number" name="tel" class="form-control">
            </div>
            <div class="col-md-3">
              <label>Incorporation Date:`</label>
              <input type="date" name="incorporation_date" class="form-control datePicker">
            </div>
            <div class="col-md-3">
              <label>City:</label>
              <input type="text" class="form-control" name="city">
            </div>
            <div class="col-md-3">
              <label>Province/State:</label>
              <input type="text" class="form-control" name="province" id="stateDropdown">
            </div>
            <div class="col-md-3">
              <label>Postal/Zip Code:</label>
              <input type="text" class="form-control" name="postal_code">
            </div>
            <div class="col-md-3">
              <label>Fax #:</label>
              <input type="text" class="form-control" name="fax">
            </div>
            <div class="col-md-3">
              <label>Owner Name:</label>
              <input type="text" class="form-control" name="owner_name">
            </div>
            <div class="col-md-3">
              <label>Company Website:</label>
              <input type="text" class="form-control" name="company_website">
            </div>
            <div class="col-md-3">
              <label>Account Payable Contact Name:</label>
              <input type="text" class="form-control" name="account_payable_contact_name">
            </div>
            <div class="col-md-3">
              <label>HST/Sales tax #:</label>
              <input type="text" class="form-control" name="hst_sales_tax">
            </div>
              <div class="col-md-3">
              <label>DUNS#:</label>
              <input type="text" class="form-control" name="duns_number">
            </div>
            <div class="col-md-3">
              <label>Annual Sales:</label>
              <input type="text" class="form-control" name="annual_sales">
            </div>
            <div class="col-md-3">
              <label>Credit Requested:</label>
              <input type="text" class="form-control" name="credit_requested">
            </div>
          </div>

          <div class="mt-3">
            <button type="button" class="next btn btn-primary">Next</button>
          </div>
        </div>

        <!-- STEP 2 -->
        <div class="step" style="display:none;">
          <h3>Bank Information</h3>

          <div class="row">
            <div class="col-md-3">
              <label>Bank Name:</label>
              <input type="text" class="form-control" name="bank_name">
            </div>
            <div class="col-md-3">
              <label>Address:</label>
              <input type="text" class="form-control" name="bank_address">
            </div>
            <div class="col-md-3">
              <label>Tel #:</label>
              <input type="number" class="form-control" name="bank_tel">
            </div>
            <div class="col-md-3">
              <label>City:</label>
              <input class="form-control" name="bank_city" type="text">
            </div>
            <div class="col-md-3">
              <label>Province/State:</label>
              <input type="text" class="form-control" name="bank_province">
            </div>
            <div class="col-md-3">
              <label>Postal/Zip Code:</label>
              <input type="text" class="form-control" name="bank_postal_code">
            </div>
            <div class="col-md-3">
              <label>Fax #:</label>
              <input type="text" class="form-control" name="bank_fax">
            </div>
            <div class="col-md-3">
              <label>Bank Contact Name:</label>
              <input type="text" class="form-control" name="bank_contact_name">
            </div>
            <div class="col-md-3">
              <label>Account Number:</label>
              <input type="text" class="form-control" name="account_number">
            </div>
            <div class="col-md-3">
              <label>ABA Routing/Transit Number:</label>
              <input type="text" class="form-control" name="aba_routing_transit_number">
            </div>
          </div>

          <div class="mt-3">
            <button type="button" class="prev btn btn-secondary me-2">Back</button>
            <button type="button" class="next btn btn-primary">Next</button>
          </div>
        </div>

        <!-- STEP 3 -->
        <div class="step" style="display:none;">
          <h3>Trade References</h3>

          <div class="row">
            <div class="col-md-3">
              <label>Trade Reference(1):</label>
              <input type="text" class="form-control" name="trade_reference_1">
            </div>
            <div class="col-md-3">
              <label>Email Address:</label>
              <input type="email" class="form-control" name="email_address_1">
            </div>
            <div class="col-md-3">
              <label>Address:</label>
              <input type="text" class="form-control" name="address_1">
            </div>
            <div class="col-md-3">
              <label>Tel #:</label>
              <input type="number" class="form-control" name="tel_1">
            </div>



            <div class="col-md-3">
              <label>City:</label>
              <input type="text" class="form-control" name="city_1">
            </div>
            <div class="col-md-3">
              <label>Province/State:</label>
              <input type="text" class="form-control" name="province_1">
            </div>
            <div class="col-md-3">
              <label>Postal/Zip Code:</label>
              <input type="text" class="form-control" name="postal_code_1">
            </div>
            <div class="col-md-3">
              <label>Fax #:</label>
              <input type="text" class="form-control" name="fax_1">
            </div>
            <div class="col-md-3">
              <label>Trade Reference(2):</label>
              <input type="text" class="form-control" name="trade_reference_2">
            </div>
            <div class="col-md-3">
              <label>Email Address:</label>
              <input type="email" class="form-control" name="email_address_2">
            </div>
            <div class="col-md-3">
              <label>Address:</label>
              <input type="text" class="form-control" name="address_2">
            </div>
            <div class="col-md-3">
              <label>Tel #:</label>
              <input type="number" class="form-control" name="tel_2">
            </div>

            <div class="col-md-3">
              <label>City:</label>
              <input class="form-control" name="city_2" type="text">
            </div>
            <div class="col-md-3">
              <label>Province/State:</label>
              <input type="text" class="form-control" name="province_2">
            </div>
            <div class="col-md-3">
              <label>Postal/Zip Code:</label>
              <input type="text" class="form-control" name="postal_code_2">
            </div>
            <div class="col-md-3">
              <label>Fax #:</label>
              <input type="text" class="form-control" name="fax_2">
            </div>
            <div class="col-md-3">
              <label>Trade Reference(3):</label>
              <input type="text" class="form-control" name="trade_reference_3">
            </div>
            <div class="col-md-3">
              <label>Email Address:</label>
              <input type="email" class="form-control" name="email_address_3">
            </div>
            <div class="col-md-3">
              <label>Address:</label>
              <input type="text" class="form-control" name="address_3">
            </div>
            <div class="col-md-3">
              <label>Tel #:</label>
              <input type="number" class="form-control" name="tel_3">
            </div>

            <div class="col-md-3">
              <label>City:</label>
              <input type="text" class="form-control" name="city_3">
            </div>
            <div class="col-md-3">
              <label>Province/State:</label>
              <input type="text" class="form-control" name="province_3">
            </div>
            <div class="col-md-3">
              <label>Postal/Zip Code:</label>
              <input type="text" class="form-control" name="postal_code_3">
            </div>
            <div class="col-md-3">
              <label>Fax #:</label>
              <input type="text" class="form-control" name="fax_3">
            </div>
          </div>

          <div class="mt-3">
            <button type="button" class="prev btn btn-secondary me-2">Back</button>
            <button type="button" class="next btn btn-primary">Next</button>
          </div>
        </div>

        <!-- STEP 4 -->
        <div class="step" style="display:none;">

          <h4 style="text-align: center;font-weight: 700;">Cargo Convoy Inc. – Summary of Terms & Conditions</h4>
          <h5 style="text-align: center;margin-bottom: 30px;font-weight: 500;">
            By submitting this credit application, the undersigned (“Customer”) agrees to the following key terms
            governing business with Cargo Convoy Inc.
          </h5>

          <ol>
            <li style="margin-bottom: 10px;"><strong>Role</strong>: Cargo Convoy Inc. acts solely as a licensed freight
              broker, arranging transportation through third-party carriers. We are not a motor carrier.</li>
            <li style="margin-bottom: 10px;"><strong>Payment Terms</strong>: All invoices are due within 30 days. Late
              payments may incur interest and collection fees. Quotes are subject to change based on carrier
              availability.
            </li>
            <li style="margin-bottom: 10px;"><strong>Liability</strong>: Cargo Convoy is not liable for shipment loss,
              delay, or damage. Claims must be filed directly with the carrier within 9 months. Our liability is limited
              to the brokerage fee earned for the shipment.</li>
            <li style="margin-bottom: 10px;"><strong>Credit Risk</strong>: Credit terms are granted at Cargo Convoy’s
              discretion. The customer remains responsible for payment, even if a consignee or third party fails to pay.
            </li>
            <li style="margin-bottom: 10px;"><strong>Shipment Accuracy</strong>: Customers must ensure shipment details
              (weight, classification, hazardous goods, etc.) are accurate. Incorrect data may result in adjusted
              charges.
            </li>
            <li style="margin-bottom: 10px;"><strong>Cancellation & Delays</strong>: Last-minute cancellations or delays
              may result in accessorial charges including TONU, layovers, or detention.</li>
            <li style="margin-bottom: 10px;"><strong>Non-Circumvention</strong>: Customers agree not to directly engage
              any carrier introduced by Cargo Convoy for 12 months. Violation incurs a 25% penalty on related business.
            </li>
            <li style="margin-bottom: 10px;"><strong>Platform Use</strong>: Any digital tracking tools or shipment data
              provided by Cargo Convoy are for convenience only and not guaranteed to be accurate or real-time.</li>
            <li style="margin-bottom: 10px;"><strong>Dispute Resolution</strong>: Parties agree to attempt resolution
              through mutual negotiation and mediation prior to legal action. Jurisdiction is Pennsylvania, USA.</li>
            <li style="margin-bottom: 10px;"><strong>Contact</strong>: support@cargoconvoy.co | +1 610-400-7068</li>
          </ol>

          <div class="form-check">
            <input type="checkbox" class="form-check-input" name="self_declaration" required>
            <label class="form-check-label">
              I, the undersigned, legally authorized by the company, do declare that the information given by myself is
              to the extent of my knowledge, exact. I authorize your Company and/or any Apent authorized to do so, to
              conduct a full investigation with my Bank and/or trade references for the sole purpose of credit granting.
              I also acknowledge that this credit information will be periodically updated for the purpose of reviewing
              our credit standing. The credit granting remains our Company's prerogative and therefore could be
              cancelled at any time without notice.
            </label>
          </div>

          <div class="mt-3">
            <button type="button" class="prev btn btn-secondary me-2">Back</button>
            <button type="submit" class="btn btn-success">Submit</button>
          </div>
        </div>

      </form>
    </div>

  </div>
</div>
</div>

<!-- <div class="contact-g-map">
  <iframe
    src="https://www.google.com/maps/embed?pb=!3m2!1sen!2sin!4v1719432119825!5m2!1sen!2sin!6m8!1m7!1s2QEkQSKtmmUsJrzm1U-VJQ!2m2!1d39.95971616140046!2d-75.27233381246536!3f65.61442!4f0!5f0.7820865974627469"></iframe>
</div> -->

<script>
  jQuery(document).ready(function ($) {

    let step = 0;
    let steps = $(".step");

    function showStep(i) {
      steps.hide();
      steps.eq(i).show();
    }

    showStep(step);

    $(".next").click(function () {
      step++;
      showStep(step);
    });

    $(".prev").click(function () {
      step--;
      showStep(step);
    });

  });
</script>
<script>
  jQuery("#creditForm").submit(function (e) {
    e.preventDefault();

    let formData = jQuery(this).serialize();

    jQuery.ajax({
      url: "<?php echo admin_url('admin-ajax.php'); ?>",
      type: "POST",
      data: formData + '&action=save_credit_application',
      success: function () {
        alert("Application Submitted Successfully!");
        location.reload();
      }
    });
  });
</script>

<?php
include('component/footer.php');?>