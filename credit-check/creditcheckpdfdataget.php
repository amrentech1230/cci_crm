<?php if (isset($_GET['success']) && $_GET['success'] == '1'): ?>
    <script>
        alert('Form Submitted Successfully');
        window.location.href = 'index.php';
    </script>
<?php endif; ?>

<?php
require 'vendor/autoload.php';
include('include/db.php');
use setasign\Fpdi\Fpdi;

if (!isset($_GET['id'])) {
    echo "Error: No ID provided.";
    exit();
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM credit WHERE id = $id";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);

    // Generate PDF
    ob_start();
    error_reporting(0);
    ini_set('display_errors', 0);
    
    // Initialize FPDI
    $pdf = new Fpdi();
    $pdf->AddPage();
    $pdf->setSourceFile('assets/Credit application form CCI.pdf');
    $templateId = $pdf->importPage(1);
    $pdf->useTemplate($templateId);
    
    // Set HTML content
    $html = '
        <style>
            td{
              font-size:11px !important;
            }
        </style>
        <table border="1" cellpadding="9">
            <tr style="background-color:#507181; color:white;">
                <th colspan="4" style="font-size:20px; padding-left: 5px; border-left: 2px solid #F1894C;">
                    CREDIT <b>APPLICATION</b>
                </th>
            </tr>
            <tr>
                <th style="width:75%; background-color:#f2f2f2;"><b>General Information</b></th>
                <th style="width:25%;">Date</th>
            </tr>
            <tr>
                <td style="width:75%;">' . $row['company_name'] . '</td>
                <td style="width:25%;">' . $row['incorporation_date'] . '</td>
            </tr>
            <tr>
                <td style="width:65%;">' . $row['address'] . '</td>
                <td style="width:35%;">' . $row['tel'] . '</td>
            </tr>
            <tr>
                <td style="width:30%;">' . $row['city'] . '</td>
                <td style="width:20%;">' . $row['province'] . '</td>
                <td style="width:20%;">' . $row['postal_code'] . '</td>
                <td style="width:30%;">' . $row['fax'] . '</td>
            </tr>
            <tr>
                <td style="width:50%;">' . $row['owner_name'] . '</td>
                <td style="width:50%;">' . $row['company_website'] . '</td>
            </tr>
            <tr>
                <td style="width:40%;">' . $row['account_payable_contact_name'] . '</td>
                <td style="width:20%;">' . $row['hst_sales_tax'] . '</td>
                <td style="width:20%;">' . $row['annual_sales'] . '</td>
                <td style="width:20%;">' . $row['credit_requested'] . '</td>
            </tr>
            <tr>
                <th colspan="4" style="background-color:#f2f2f2;"><b>Bank Information</b></th>
            </tr>
            <tr>
                <td colspan="4">' . $row['bank_name'] . '</td>
            </tr>
            <tr>
                <td style="width:75%;">' . $row['bank_address'] . '</td>
                <td style="width:25%;">' . $row['bank_tel'] . '</td>
            </tr>
            <tr>
                <td style="width:30%;">' . $row['bank_city'] . '</td>
                <td style="width:20%;">' . $row['bank_province'] . '</td>
                <td style="width:20%;">' . $row['bank_postal_code'] . '</td>
                <td style="width:30%;">' . $row['bank_fax'] . '</td>
            </tr>
            <tr>
                <td style="width:40%;">' . $row['bank_contact_name'] . '</td>
                <td style="width:30%;">' . $row['account_number'] . '</td>
                <td style="width:30%;">' . $row['aba_routing_transit_number'] . '</td>
            </tr>
            <tr>
                <th colspan="4" style="background-color:#f2f2f2; width:100%;"><b>Trade References</b></th>
            </tr>
            <tr>
                <td style="width:50%">Trade Reference (1)</td>
                <td style="width:50%">Email Address</td>
            </tr>
            <tr>
                <td style="width:75%;">' . $row['trade_reference_1'] . '</td>
                <td style="width:25%;">' . $row['email_address_1'] . '</td>
            </tr>
            <tr>
                <td style="width:30%;">' . $row['address_1'] . '</td>
                <td style="width:20%;">' . $row['tel_1'] . '</td>
                <td style="width:20%;">' . $row['city_1'] . '</td>
                <td style="width:30%;">' . $row['province_1'] . '</td>
            </tr>
            <tr>
                <td style="width:50%">Trade Reference (2)</td>
                <td style="width:50%">Email Address</td>
            </tr>
            <tr>
                <td style="width:75%;">' . $row['trade_reference_2'] . '</td>
                <td style="width:25%;">' . $row['email_address_2'] . '</td>
            </tr>
            <tr>
                <td style="width:30%;">' . $row['address_2'] . '</td>
                <td style="width:20%;">' . $row['tel_2'] . '</td>
                <td style="width:20%;">' . $row['city_2'] . '</td>
                <td style="width:30%;">' . $row['province_2'] . '</td>
            </tr>
            <tr>
                <td style="width:50%">Trade Reference (3)</td>
                <td style="width:50%">Email Address</td>
            </tr>
            <tr>
                <td style="width:75%;">' . $row['trade_reference_3'] . '</td>
                <td style="width:25%;">' . $row['email_address_3'] . '</td>
            </tr>
            <tr>
                <td style="width:30%;">' . $row['address_3'] . '</td>
                <td style="width:20%;">' . $row['tel_3'] . '</td>
                <td style="width:20%;">' . $row['city_3'] . '</td>
                <td style="width:30%;">' . $row['province_3'] . '</td>
            </tr>
            <tr>
              <td style="width:100%">
                <p>"I, the undersigned, legally authorized by the company, do declare that the information given by myself is to the extent of my knowledge, exact. I authorize your Company and/or any Agent authorized to do so, to conduct a full investigation with my Bank and/or trade references for the sole purpose of credit granting. I also acknowledge that this credit information will be periodically updated for the purpose of reviewing our credit standing. The credit granting remains our Company s prerogative and therefore could be cancelled at any time without notice."</p>
                <div>Authorized Signature: ' . $row['authorize_signature'] . '</div><hr>
              </td>
            </tr>
            <tr>
                <th colspan="4" style="background-color:#f2f2f2; width:100%;"><b>Do Not Write Below, Credit Department Use only</b></th>
            </tr>
            <tr>
                <td style="width:50%">Attention:</td>
                <td style="width:50%">Date:</td>
            </tr>
            <tr>
                <td style="width:50%">Credit Amount Approved</td>
                <td style="width:50%">Signing Officer</td>
            </tr>
        </table>
    ';

    // Write HTML to PDF
    $pdf->writeHTML($html, true, false, true, false, '');

    // Clear buffer and generate PDF
    ob_end_clean();
    $pdf->Output('Credit_Application_' . time() . '.pdf', 'D');
    exit();
} else {
    echo "Error: No data found for ID $id.";
    exit();
}
?>
