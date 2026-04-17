<?php
require 'vendor/autoload.php';
include('include/db.php');
use setasign\Fpdi\Fpdi;
use Google\Client;
use Google\Service\Sheets;

function sanitizeInput($conn, $data) {
    return mysqli_real_escape_string($conn, trim($data));
}

if (isset($_POST['submit'])) {
    if (empty($_POST['check_term_conditon']) || $_POST['check_term_conditon'] !== 'Yes') {
        echo "Error: You must agree with our terms and conditions.";
        exit();
    }

    // Sanitize input data
    $fields = [
       'company_name', 'date', 'address', 'tel', 'incorporation_date', 'city', 'province', 'postal_code', 'fax', 
'owner_name', 'company_website', 'account_payable_contact_name', 'hst_sales_tax', 'annual_sales', 
'credit_requested', 'bank_name', 'bank_address', 'bank_tel', 'bank_city', 'bank_province', 
'bank_postal_code', 'bank_fax', 'bank_contact_name', 'account_number', 'aba_routing_transit_number', 
'trade_reference_1', 'email_address_1', 'address_1', 'tel_1', 'city_1', 'province_1', 'postal_code_1', 
'fax_1', 'trade_reference_2', 'email_address_2', 'address_2', 'tel_2', 'city_2', 'province_2', 
'postal_code_2', 'fax_2', 'trade_reference_3', 'email_address_3', 'address_3', 'tel_3', 'city_3', 
'province_3', 'postal_code_3', 'fax_3', 'check_term_conditon', 'authorize_signature'
    ];

    $data = [];
    foreach ($fields as $field) {
        $data[$field] = sanitizeInput($conn, $_POST[$field] ?? '');
    }

    // Insert data into database
    $sql = "INSERT INTO credit (`" . implode("`,`", array_keys($data)) . "`) VALUES ('" . implode("','", $data) . "')";


    if (mysqli_query($conn, $sql)) {
        $last_id = mysqli_insert_id($conn);
        addToGoogleSheet($data); // Send data to Google Sheet
        echo "<script>
            alert('Data Submitted Successfully');
            window.location.href = 'index.php';
        </script>";
        exit();
    } else {
        $_SESSION['error'] = "Error: " . mysqli_error($conn);
        header('Location: index.php');
        exit();
    }
    
}

function addToGoogleSheet($data) {
    try {
        $client = new Client();
        $client->setAuthConfig('./credentials.json'); // Path to your service account JSON
        $client->addScope(Sheets::SPREADSHEETS);

        $service = new Sheets($client);
        // $spreadsheetId = '1oREMLAQMTlwr8E82TDCBXcIjqVxsjTbqRnCPtZnziIw';
        $spreadsheetId = '1hwxmwHMkcH-XXonTg6p0pPJJoDA_99a-t0ESqQW6sk0';
        $range = 'Sheet1!A1';

        // Convert data to a row
        $values = [
            array_values($data)
        ];
        
        $body = new Google\Service\Sheets\ValueRange([
            'values' => $values
        ]);

        $params = ['valueInputOption' => 'RAW'];
        $service->spreadsheets_values->append($spreadsheetId, $range, $body, $params);
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
}

?>
