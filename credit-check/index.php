<?php
 include('include/db.php');
 include('include/header.php');
?>
<?php
// Query to get cities
$sql = "SELECT * FROM cities"; // Change 'cities' to your actual table name
$result = mysqli_query($conn, $sql);


// Query to get cities
$sql_state = "SELECT * FROM states"; // Change 'states' to your actual table name
$results = mysqli_query($conn, $sql_state);
 ?>

<style>
.logo {
    text-align: center;
}

.logo img {
    display: block;
    margin: 0 auto;
    width: 200px;
}
</style>

<section class="credit-check">
  <div class="container">
    <div class="logo">
    <img src="https://cargoconvoy.co/wp-content/uploads/2026/02/cargo-convyo.png" alt="Cargo Convoy Logo" class="logo-img">
</div>
    <form action="createdatasave.php" method="post">
      <div class="information">
        <h4>General Information</h4>
        <div class="row">
          <div class="col-md-3">
            <div class="form-group">
              <label>Company Name:</label>
              <input type="text" name="company_name" class="form-control">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Date:</label>
              <input type="date" name="date" class="form-control datePicker">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Address:</label>
              <input type="text" name="address" class="form-control">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Tel #:</label>
              <input type="number" name="tel" class="form-control">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Incorporation Date:</label>
              <input type="date" name="incorporation_date" class="form-control datePicker">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>City:</label>
              <input type="text" class="form-control" name="city">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Province/State:</label>
              <select class="form-control" name="province" id="stateDropdown">
                <option>Select State</option>
                <?php
                      if (mysqli_num_rows($results) > 0) {
                            while ($row = mysqli_fetch_assoc($results)) { ?>
                <option value="<?php echo $row['name']; ?>"><?php echo $row['name']; ?></option>
                <?php  }
                        }
                      ?>
              </select>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Postal/Zip Code:</label>
              <input type="text" class="form-control" name="postal_code">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Fax #:</label>
              <input type="text" class="form-control" name="fax">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Owner Name:</label>
              <input type="text" class="form-control" name="owner_name">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Company Website:</label>
              <input type="text" class="form-control" name="company_website">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Account Payable Contact Name:</label>
              <input type="text" class="form-control" name="account_payable_contact_name">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>HST/Sales tax #:</label>
              <input type="text" class="form-control" name="hst_sales_tax">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Annual Sales:</label>
              <input type="text" class="form-control" name="annual_sales">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Credit Requested:</label>
              <input type="text" class="form-control" name="credit_requested">
            </div>
          </div>
        </div>
      </div>

      <?php
// Query to get cities
$sql = "SELECT * FROM cities"; // Change 'cities' to your actual table name
$result = mysqli_query($conn, $sql);


// Query to get cities
$sql_state = "SELECT * FROM states"; // Change 'states' to your actual table name
$results = mysqli_query($conn, $sql_state);
 ?>
      <div class="information">
        <h4>Bank Information</h4>
        <div class="row">
          <div class="col-md-3">
            <div class="form-group">
              <label>Bank Name:</label>
              <input type="text" class="form-control" name="bank_name">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Address:</label>
              <input type="text" class="form-control" name="bank_address">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Tel #:</label>
              <input type="number" class="form-control" name="bank_tel">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>City:</label>
              <input class="form-control" name="bank_city" type="text">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Province/State:</label>
              <select class="form-control" name="bank_province">
                <option>Select State</option>
                <?php
                      if (mysqli_num_rows($results) > 0) {
                            while ($row = mysqli_fetch_assoc($results)) { ?>
                <option value="<?php echo $row['name']; ?>"><?php echo $row['name']; ?></option>
                <?php  }
                        }
                      ?>
              </select>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Postal/Zip Code:</label>
              <input type="text" class="form-control" name="bank_postal_code">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Fax #:</label>
              <input type="text" class="form-control" name="bank_fax">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Bank Contact Name:</label>
              <input type="text" class="form-control" name="bank_contact_name">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Account Number:</label>
              <input type="text" class="form-control" name="account_number">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>ABA Routing/Transit Number:</label>
              <input type="text" class="form-control" name="aba_routing_transit_number">
            </div>
          </div>
        </div>
      </div>
      <div class="information">
        <h4>Trade References</h4>
        <div class="row">
          <div class="col-md-3">
            <div class="form-group">
              <label>Trade Reference(1):</label>
              <input type="text" class="form-control" name="trade_reference_1">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Email Address:</label>
              <input type="email" class="form-control" name="email_address_1">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Address:</label>
              <input type="text" class="form-control" name="address_1">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Tel #:</label>
              <input type="number" class="form-control" name="tel_1">
            </div>
          </div>

          <?php
                // Query to get cities
                $sql = "SELECT * FROM cities"; // Change 'cities' to your actual table name
                $result = mysqli_query($conn, $sql);
                
                
                // Query to get cities
                $sql_state = "SELECT * FROM states"; // Change 'states' to your actual table name
                $results = mysqli_query($conn, $sql_state);
            ?>

          <div class="col-md-3">
            <div class="form-group">
              <label>City:</label>
              <input type="text" class="form-control" name="city_1">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Province/State:</label>
              <select class="form-control" name="province_1">
                <option>Select State</option>
                <?php
                      if (mysqli_num_rows($results) > 0) {
                            while ($row = mysqli_fetch_assoc($results)) { ?>
                <option value="<?php echo $row['name']; ?>"><?php echo $row['name']; ?></option>
                <?php  }
                        }
                      ?>
              </select>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Postal/Zip Code:</label>
              <input type="text" class="form-control" name="postal_code_1">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Fax #:</label>
              <input type="text" class="form-control" name="fax_1">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Trade Reference(2):</label>
              <input type="text" class="form-control" name="trade_reference_2">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Email Address:</label>
              <input type="email" class="form-control" name="email_address_2">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Address:</label>
              <input type="text" class="form-control" name="address_2">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Tel #:</label>
              <input type="number" class="form-control" name="tel_2">
            </div>
          </div>

          <?php
                // Query to get cities
                $sql = "SELECT * FROM cities"; // Change 'cities' to your actual table name
                $result = mysqli_query($conn, $sql);
                
                
                // Query to get cities
                $sql_state = "SELECT * FROM states"; // Change 'states' to your actual table name
                $results = mysqli_query($conn, $sql_state);
            ?>

          <div class="col-md-3">
            <div class="form-group">
              <label>City:</label>
              <input class="form-control" name="city_2" type="text">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Province/State:</label>
              <select class="form-control" name="province_2">
                <option>Select State</option>
                <?php
                      if (mysqli_num_rows($results) > 0) {
                            while ($row = mysqli_fetch_assoc($results)) { ?>
                <option value="<?php echo $row['name']; ?>"><?php echo $row['name']; ?></option>
                <?php  }
                        }
                      ?>
              </select>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Postal/Zip Code:</label>
              <input type="text" class="form-control" name="postal_code_2">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Fax #:</label>
              <input type="text" class="form-control" name="fax_2">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Trade Reference(3):</label>
              <input type="text" class="form-control" name="trade_reference_3">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Email Address:</label>
              <input type="email" class="form-control" name="email_address_3">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Address:</label>
              <input type="text" class="form-control" name="address_3">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Tel #:</label>
              <input type="number" class="form-control" name="tel_3">
            </div>
          </div>

          <?php
                // Query to get cities
                $sql = "SELECT * FROM cities"; // Change 'cities' to your actual table name
                $result = mysqli_query($conn, $sql);
                
                
                // Query to get cities
                $sql_state = "SELECT * FROM states"; // Change 'states' to your actual table name
                $results = mysqli_query($conn, $sql_state);
                 ?>

          <div class="col-md-3">
            <div class="form-group">
              <label>City:</label>
              <input type="text" class="form-control" name="city_3">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Province/State:</label>
              <select class="form-control" name="province_3">
                <option>Select State</option>
                <?php
                      if (mysqli_num_rows($results) > 0) {
                            while ($row = mysqli_fetch_assoc($results)) { ?>
                <option value="<?php echo $row['name']; ?>"><?php echo $row['name']; ?></option>
                <?php  }
                        }
                      ?>
              </select>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Postal/Zip Code:</label>
              <input type="text" class="form-control" name="postal_code_3">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Fax #:</label>
              <input type="text" class="form-control" name="fax_3">
            </div>
          </div>
        </div>
      </div>



      <div class="information">
        <h4>Cargo Convoy Inc. – Summary of Terms & Conditions</h4>
        <h5 style="text-align: center;margin-bottom: 30px;">
          By submitting this credit application, the undersigned (“Customer”) agrees to the following key terms
          governing business with Cargo Convoy Inc.
        </h5>

        <ol>
          <li style="margin-bottom: 10px;"><strong>Role</strong>: Cargo Convoy Inc. acts solely as a licensed freight
            broker, arranging transportation through third-party carriers. We are not a motor carrier.</li>
          <li style="margin-bottom: 10px;"><strong>Payment Terms</strong>: All invoices are due within 30 days. Late
            payments may incur interest and collection fees. Quotes are subject to change based on carrier availability.
          </li>
          <li style="margin-bottom: 10px;"><strong>Liability</strong>: Cargo Convoy is not liable for shipment loss,
            delay, or damage. Claims must be filed directly with the carrier within 9 months. Our liability is limited
            to the brokerage fee earned for the shipment.</li>
          <li style="margin-bottom: 10px;"><strong>Credit Risk</strong>: Credit terms are granted at Cargo Convoy’s
            discretion. The customer remains responsible for payment, even if a consignee or third party fails to pay.
          </li>
          <li style="margin-bottom: 10px;"><strong>Shipment Accuracy</strong>: Customers must ensure shipment details
            (weight, classification, hazardous goods, etc.) are accurate. Incorrect data may result in adjusted charges.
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
      </div>





      <div class="col-md-12">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="check_term_conditon" value="Yes" id="flexCheckDefault">
          <p>
            I, the undersigned, legally authorized by the company, do declare that the information given by myself is to
            the extent of my knowledge, exact. I authorize your Company and/or any Apent authorized to do so, to conduct
            a full investigation with my Bank and/or trade references for the sole purpose of credit granting. I also
            acknowledge that this credit information will be periodically updated for the purpose of reviewing our
            credit standing. The credit granting remains our Company's prerogative and therefore could be cancelled at
            any time without notice.
          </p>
        </div>
      </div>
      <div class="col-md-12">
        <div class="form-group">
          <label style="font-weight: 700; font-size: 14px; color: #636363;">Authorized Signature:</label>
          <textarea class="form-control" rows="3" id="authorize_signature" name="authorize_signature"></textarea>
        </div>
      </div>
      <div class="information">
        <h4>Do Not write Below, Credit Department Use Only</h4>
        <div class="row">
          <div class="col-md-3">
            <div class="form-group">
              <label>Attention:</label>
              <input type="text" class="form-control" name="attention">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Date:</label>
              <input type="date" class="form-control" name="credit_date">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Credit Amount Approved:</label>
              <input type="text" class="form-control" name="credit_amount_approved">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Signing Officer:</label>
              <input type="text" class="form-control" name="signing_officer">
            </div>
          </div>
        </div>
      </div>
      <div class="text-center">
        <button type="submit" name="submit" class="btn btn-primary">Submit</button>
      </div>
    </form>
  </div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const today = new Date().toISOString().split('T')[0];
    const datePickers = document.getElementsByClassName('datePicker');

    for (let i = 0; i < datePickers.length; i++) {
      datePickers[i].setAttribute('min', today);
    }
  });
</script>
<?php include('include/footer.php'); ?>