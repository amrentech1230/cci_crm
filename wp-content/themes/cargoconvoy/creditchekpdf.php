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

$data = mysqli_fetch_assoc($result);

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
        <th style="width:25%;">Date: '.$data['date'].'</th>
    </tr>
    <tr>
        <td style="width:75%;">Company Name: ' . $data['company_name'] . '</td>
        <td style="width:25%;">Incorporation Date: '. $data['incorporation_date'] .'</td>
    </tr>
    <tr>
        <td style="width:65%;">Address: ' . $data['address'] . '</td>
        <td style="width:35%;">Tel #: ' . $data['tel'] . '</td>
    </tr>
    <tr>
        <td style="width:30%;">City: ' . $data['city'] . '</td>
        <td style="width:20%;">Province/State: ' . $data['province'] . '</td>
        <td style="width:20%;">Postal/Zip Code: ' . $data['postal_code'] . '</td>
        <td style="width:30%;">Fax #: ' . $data['fax'] . '</td>
    </tr>
    <tr>
        <td style="width:50%;">Owner Name: ' . $data['owner_name'] . '</td>
        <td style="width:50%;">Company Website: ' . $data['company_website'] . '</td>
    </tr>
    <tr>
        <td style="width:40%;">Account Payable Contact Name: ' . $data['account_payable_contact_name'] . '</td>
        <td style="width:20%;">HST/Sales tax #: ' . $data['hst_sales_tax'] . '</td>
        <td style="width:20%;">Annual Sales: ' . $data['annual_sales'] . '</td>
        <td style="width:20%;">Credit Requested: ' . $data['credit_requested'] . '</td>
    </tr>
    <tr>
        <th colspan="4" style="background-color:#f2f2f2;"><b>Bank Information</b></th>
    </tr>
    <tr>
        <td colspan="4">Bank Name: ' . $data['bank_name'] . '</td>
    </tr>
    <tr>
        <td style="width:75%;">Address: ' . $data['bank_address'] . '</td>
        <td style="width:25%;">Tel #: ' . $data['bank_tel'] . '</td>
    </tr>
    <tr>
        <td style="width:30%;">City: ' . $data['bank_city'] . '</td>
        <td style="width:20%;">Province/State: ' . $data['bank_province'] . '</td>
        <td style="width:20%;">Postal/Zip Code: ' . $data['bank_postal_code'] . '</td>
        <td style="width:30%;">Fax #: ' . $data['bank_fax'] . '</td>
    </tr>
    <tr>
        <td style="width:40%;">Bank Contact Name: ' . $data['bank_contact_name'] . '</td>
        <td style="width:30%;">Account Number: ' . $data['account_number'] . '</td>
        <td style="width:30%;">ABA Routing/Transit Number: ' . $data['aba_routing_transit_number'] . '</td>
    </tr>
    <tr>
        <th colspan="4" style="background-color:#f2f2f2; width:100%;"><b>Trade References</b></th>
    </tr>
    <tr>
        <td style="width:50%">Trade Reference (1): '.$data['trade_reference_1'].' </td>
        <td style="width:50%">Email Address: '.$data['email_address_1'].'</td>
    </tr>
    <tr>
        <td style="width:75%">Address '.$data['email_address_1'].'</td>
        <td style="width:25%">Tel #: '.$data['tel_1'].'</td>
    </tr>
    <tr>
        <td style="width:30%">City: '.$data['city_1'].'</td>
        <td style="width:20%">Province/State: '.$data['province_1'].'</td>
        <td style="width:20%">Postal/Zip Code: '.$data['postal_code_1'].'</td>
        <td style="width:30%">Fax #: '.$data['fax_1'].'</td>
    </tr>
    <tr>
        <td style="width:50%">Trade Reference (2): ' . $data['trade_reference_2'] . '</td>
        <td style="width:50%">Email Address: ' . $data['email_address_2'] . '</td>
    </tr>
    <tr>
        <td style="width:75%">Address: ' . $data['address_2'] . '</td>
        <td style="width:25%">Tel #: ' . $data['tel_2'] . '</td>
    </tr>
    <tr>
        <td style="width:30%">City: '. $data['city_2'] . '</td>
        <td style="width:20%">Province/State: '. $data['province_2'] . '</td>
        <td style="width:20%">Postal/Zip Code: '. $data['postal_code_2'] . '</td>
        <td style="width:30%">Fax #: '. $data['fax_2'] . '</td>
    </tr>
    <tr>
        <td style="width:50%">Trade Reference (3): '. $data['trade_reference_3'] . '</td>
        <td style="width:50%">Email Address: '. $data['email_address_3'] . '</td>
    </tr>
    <tr>
        <td style="width:75%">Address: '. $data['address_3'] . '</td>
        <td style="width:25%">Tel #: '. $data['tel_3'] . '</td>
    </tr>
    <tr>
        <td style="width:30%">City: '. $data['city_3'] . '</td>
        <td style="width:20%">Province/State: '. $data['province_3'] . '</td>
        <td style="width:20%">Postal/Zip Code: '. $data['postal_code_3'] . '</td>
        <td style="width:30%">Fax #: '. $data['fax_3'] . '</td>
    </tr>
    <tr>
      <td style="width:100%">
        <p><strong>'. $data['*check_term_conditon'] .'</strong> "I, the undersigned, legally authorized by the company, do declare that the information given by myself is to the extent of my knowledge, exact. I authorize your Company and/or any Agent authorized to do so, to conduct a full investigation with my Bank and/or trade references for the sole purpose of credit granting. I also acknowledge that this credit information will be periodically updated for the purpose of reviewing our credit standing. The credit granting remains our Company s prerogative and therefore could be cancelled at any time without notice."</p>
        <div>Authorized Signature: '.$data['authorize_signature'].'</div><hr>
      </td>
    </tr>
    <tr>
        <th colspan="4" style="background-color:#f2f2f2; width:100%;"><b>Do Not Write Below, Credit Department Use only</b></th>
    </tr>
    <tr>
        <td style="width:50%">Attention: '.$data['attention'].'</td>
        <td style="width:50%">Date: '.$data['credit_date'].'</td>
    </tr>
    <tr>
        <td style="width:50%">Credit Amount Approved: '.$data['credit_amount_approved'].'</td>
        <td style="width:50%">Signing Officer: '.$data['signing_officer'].'</td>
    </tr>
</table>
';

// Write HTML to PDF
$pdf->writeHTML($html, true, false, true, false, '');

// Clear buffer and generate PDF
ob_end_clean();
$filePath = 'uploads/Credit_Application_' . $id . '.pdf';
$pdf->Output($filePath, 'F'); // Save file on server
exit();
