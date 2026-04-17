<?php if (isset($_GET['success']) && $_GET['success'] == '1'): ?>
    <script>
        alert('Form Submitted Successfully');
        window.location.href = 'index.php';
    </script>
<?php endif; ?>
<?php
require 'vendor/autoload.php';
include('include/db.php');

use setasign\Fpdi\Tcpdf\Fpdi;

if (!isset($_GET['id'])) {
    echo "Invalid request.";
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = "SELECT * FROM credit WHERE id = '$id'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    echo "No data found.";
    exit();
}

$row = mysqli_fetch_assoc($result);

// Generate PDF using TCPDF with FPDI
$pdf = new Fpdi();
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 12);

// Sample Header
$pdf->Cell(0, 10, '', 0, 1, 'C');

// Prepare HTML
$html = '
<style>
    td{
      font-size:11px !important;
    }
</style>
<table border="1" cellpadding="9">
    <tr style="background-color:#507181; color:white;">
        <th colspan="4" style="font-size:20px; padding-left: 5px; border-left: 2px solid #F1894C;text-align:center;">
            CREDIT <b>APPLICATION</b>
        </th>
    </tr>
    <tr>
        <th style="width:75%; background-color:#f2f2f2;"><b>General Information</b></th>
        <th style="width:25%;">Date: '.$row['date'].'</th>
    </tr>
    <tr>
        <td style="width:75%;">Company Name: ' . $row['company_name'] . '</td>
        <td style="width:25%;">Incorporation Date: '. $row['incorporation_date'] .'</td>
    </tr>
    <tr>
        <td style="width:65%;">Address: ' . $row['address'] . '</td>
        <td style="width:35%;">Tel #: ' . $row['tel'] . '</td>
    </tr>
    <tr>
        <td style="width:30%;">City: ' . $row['city'] . '</td>
        <td style="width:20%;">Province/State: ' . $row['province'] . '</td>
        <td style="width:20%;">Postal/Zip Code: ' . $row['postal_code'] . '</td>
        <td style="width:30%;">Fax #: ' . $row['fax'] . '</td>
    </tr>
    <tr>
        <td style="width:50%;">Owner Name: ' . $row['owner_name'] . '</td>
        <td style="width:50%;">Company Website: ' . $row['company_website'] . '</td>
    </tr>
    <tr>
        <td style="width:40%;">Account Payable Contact Name: ' . $row['account_payable_contact_name'] . '</td>
        <td style="width:20%;">HST/Sales tax #: ' . $row['hst_sales_tax'] . '</td>
        <td style="width:20%;">Annual Sales: ' . $row['annual_sales'] . '</td>
        <td style="width:20%;">Credit Requested: ' . $row['credit_requested'] . '</td>
    </tr>
    <tr>
        <th colspan="4" style="background-color:#f2f2f2;"><b>Bank Information</b></th>
    </tr>
    <tr>
        <td colspan="4">Bank Name: ' . $row['bank_name'] . '</td>
    </tr>
    <tr>
        <td style="width:75%;">Address: ' . $row['bank_address'] . '</td>
        <td style="width:25%;">Tel #: ' . $row['bank_tel'] . '</td>
    </tr>
    <tr>
        <td style="width:30%;">City: ' . $row['bank_city'] . '</td>
        <td style="width:20%;">Province/State: ' . $row['bank_province'] . '</td>
        <td style="width:20%;">Postal/Zip Code: ' . $row['bank_postal_code'] . '</td>
        <td style="width:30%;">Fax #: ' . $row['bank_fax'] . '</td>
    </tr>
    <tr>
        <td style="width:40%;">Bank Contact Name: ' . $row['bank_contact_name'] . '</td>
        <td style="width:30%;">Account Number: ' . $row['account_number'] . '</td>
        <td style="width:30%;">ABA Routing/Transit Number: ' . $row['aba_routing_transit_number'] . '</td>
    </tr>
    <tr>
        <th colspan="4" style="background-color:#f2f2f2; width:100%;"><b>Trade References</b></th>
    </tr>
    <tr>
        <td style="width:50%">Trade Reference (1): '.$row['trade_reference_1'].' </td>
        <td style="width:50%">Email Address: '.$row['email_address_1'].'</td>
    </tr>
    <tr>
        <td style="width:75%">Address '.$row['email_address_1'].'</td>
        <td style="width:25%">Tel #: '.$row['tel_1'].'</td>
    </tr>
    <tr>
        <td style="width:30%">City: '.$row['city_1'].'</td>
        <td style="width:20%">Province/State: '.$row['province_1'].'</td>
        <td style="width:20%">Postal/Zip Code: '.$row['postal_code_1'].'</td>
        <td style="width:30%">Fax #: '.$row['fax_1'].'</td>
    </tr>
    <tr>
        <td style="width:50%">Trade Reference (2): ' . $row['trade_reference_2'] . '</td>
        <td style="width:50%">Email Address: ' . $row['email_address_2'] . '</td>
    </tr>
    <tr>
        <td style="width:75%">Address: ' . $row['address_2'] . '</td>
        <td style="width:25%">Tel #: ' . $row['tel_2'] . '</td>
    </tr>
    <tr>
        <td style="width:30%">City: '. $row['city_2'] . '</td>
        <td style="width:20%">Province/State: '. $row['province_2'] . '</td>
        <td style="width:20%">Postal/Zip Code: '. $row['postal_code_2'] . '</td>
        <td style="width:30%">Fax #: '. $row['fax_2'] . '</td>
    </tr>
    <tr>
        <td style="width:50%">Trade Reference (3): '. $row['trade_reference_3'] . '</td>
        <td style="width:50%">Email Address: '. $row['email_address_3'] . '</td>
    </tr>
    <tr>
        <td style="width:75%">Address: '. $row['address_3'] . '</td>
        <td style="width:25%">Tel #: '. $row['tel_3'] . '</td>
    </tr>
    <tr>
        <td style="width:30%">City: '. $row['city_3'] . '</td>
        <td style="width:20%">Province/State: '. $row['province_3'] . '</td>
        <td style="width:20%">Postal/Zip Code: '. $row['postal_code_3'] . '</td>
        <td style="width:30%">Fax #: '. $row['fax_3'] . '</td>
    </tr>
    <tr>
      <td style="width:100%">
        <p><strong>'. $row['*check_term_conditon'] .'</strong> "I, the undersigned, legally authorized by the company, do declare that the information given by myself is to the extent of my knowledge, exact. I authorize your Company and/or any Agent authorized to do so, to conduct a full investigation with my Bank and/or trade references for the sole purpose of credit granting. I also acknowledge that this credit information will be periodically updated for the purpose of reviewing our credit standing. The credit granting remains our Company s prerogative and therefore could be cancelled at any time without notice."</p>
        <div>Authorized Signature: '.$row['authorize_signature'].'</div><hr>
      </td>
    </tr>
    <tr>
        <th colspan="4" style="background-color:#f2f2f2; width:100%;"><b>Do Not Write Below, Credit Department Use only</b></th>
    </tr>
    <tr>
        <td style="width:50%">Attention: '.$row['attention'].'</td>
        <td style="width:50%">Date: '.$row['credit_date'].'</td>
    </tr>
    <tr>
        <td style="width:50%">Credit Amount Approved: '.$row['credit_amount_approved'].'</td>
        <td style="width:50%">Signing Officer: '.$row['signing_officer'].'</td>
    </tr>
</table>
';

// Write HTML to PDF
$pdf->writeHTML($html, true, false, true, false, '');

// Clear buffer and generate PDF
ob_end_clean();
$pdf->Output('Credit_Application_' . time() . '.pdf', 'D');
exit();
