<?php

register_activation_hook(__FILE__, 'schedule_cache_clear_event');
function schedule_cache_clear_event() {
    if (!wp_next_scheduled('clear_cache_event')) {
        wp_schedule_event(time(), 'one_second', 'clear_cache_event');
    }
}

add_action('clear_cache_event', 'clear_cache_function');
function clear_cache_function() {
    if (function_exists('wp_cache_clear_cache')) {
        wp_cache_clear_cache();
    }
}

register_deactivation_hook(__FILE__, 'unschedule_cache_clear_event');
function unschedule_cache_clear_event() {
    wp_clear_scheduled_hook('clear_cache_event');
}

add_filter('cron_schedules', 'add_custom_intervals');
function add_custom_intervals($schedules) {
    $schedules['one_second'] = array(
        'interval' => 1,
        'display'  => __('Every 1 second')
    );
    return $schedules;
}

function my_theme_setup() {
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'my_theme_setup');


function save_contact_form_data() {
    // Check if the form is submitted
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_name'])) {

        // Sanitize and validate form data
        $user_name  = sanitize_text_field($_POST['user_name']);
        $user_email = sanitize_email($_POST['user_email']);
        $user_phone = sanitize_text_field($_POST['user_phone']);
        $subject    = sanitize_text_field($_POST['subject']);
        $message    = sanitize_textarea_field($_POST['message']);

        // Ensure that the required fields are not empty
        if (!empty($user_name) && !empty($user_email) && !empty($message)) {

            // Insert the data into the contact_form table
            global $wpdb;
            $table_name = $wpdb->prefix . 'contact_form';

            // Insert form data into the table
            $wpdb->insert(
                $table_name,
                array(
                    'user_name' => $user_name,
                    'user_email' => $user_email,
                    'user_phone' => $user_phone,
                    'subject' => $subject,
                    'message' => $message,
                ),
                array('%s', '%s', '%s', '%s', '%s')
            );

            // Optionally, redirect to a thank you page
            wp_redirect(esc_url(add_query_arg('message', 'success', $_SERVER['REQUEST_URI'])));
            exit;
        }
    }
}
add_action('wp', 'save_contact_form_data');


function create_contact_form_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'contact_form';
    $charset_collate = $wpdb->get_charset_collate();

    // Check if the table exists, and if not, create it
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {
        $sql = "CREATE TABLE $table_name (
            id INT(11) NOT NULL AUTO_INCREMENT,
            user_name VARCHAR(255) NOT NULL,
            user_email VARCHAR(255) NOT NULL,
            user_phone VARCHAR(255) NOT NULL,
            subject VARCHAR(255) NOT NULL,
            message TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
}
add_action('after_setup_theme', 'create_contact_form_table');


function display_contact_form_data() {
    global $wpdb;

    $table_name = $wpdb->prefix . 'contact_form';
    $results = $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at DESC");

    if ($results) {

        echo '<div class="table-responsive">';
        echo '<table class="table table-bordered table-striped table-hover align-middle" id="contactFormData">';
        echo '<thead class="table-dark">';
        echo '<tr>';
        echo '<th>ID</th>';
        echo '<th>Name</th>';
        echo '<th>Email</th>';
        echo '<th>Phone</th>';
        echo '<th>Subject</th>';
        echo '<th>Message</th>';
        echo '<th>Created At</th>';
        echo '</tr>';
        echo '</thead>';
        echo '<tbody>';

        foreach ($results as $row) {
            echo '<tr>';
            echo '<td>' . esc_html($row->id) . '</td>';
            echo '<td>' . esc_html($row->user_name) . '</td>';
            echo '<td>' . esc_html($row->user_email) . '</td>';
            echo '<td>' . esc_html($row->user_phone) . '</td>';
            echo '<td>' . esc_html($row->subject) . '</td>';
            echo '<td>' . nl2br(esc_html($row->message)) . '</td>';
            echo '<td>' . esc_html($row->created_at) . '</td>';
            echo '</tr>';
        }

        echo '</tbody>';
        echo '</table>';
        echo '</div>';

    } else {
        echo '<div class="alert alert-warning">No form data available.</div>';
    }
}


// Handle the delete request in an AJAX function or through a form submission
function delete_contact_form_data() {
    if (isset($_POST['delete_id']) && isset($_POST['nonce']) && wp_verify_nonce($_POST['nonce'], 'delete_contact_nonce')) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'contact_form';
        $delete_id = intval($_POST['delete_id']); // Ensure ID is an integer

        // Delete the entry from the database
        $wpdb->delete($table_name, array('id' => $delete_id));

        // Return a success message or perform redirection
        wp_send_json_success(array('message' => 'Data deleted successfully.'));
    } else {
        wp_send_json_error(array('message' => 'Nonce verification failed or invalid data.'));
    }
}
add_action('wp_ajax_delete_contact_form_data', 'delete_contact_form_data');
add_action('wp_ajax_nopriv_delete_contact_form_data', 'delete_contact_form_data');



function enqueue_datatables_assets() {
    // Enqueue jQuery (if not already loaded)
    wp_enqueue_script('jquery');
    
    // Enqueue DataTables CSS and JS
    wp_enqueue_style('datatables-css', 'https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css');
    wp_enqueue_script('datatables-js', 'https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js', array('jquery'), null, true);

    // Pass ajaxurl to JavaScript
    wp_localize_script('datatables-js', 'ajaxurl', admin_url('admin-ajax.php'));
}
add_action('wp_enqueue_scripts', 'enqueue_datatables_assets');



function initialize_datatable_script() {
    ?>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        $('#contactFormData').DataTable({
            "paging": true, // Enable pagination
            "searching": true, // Enable search
            "ordering": true, // Enable sorting
            "order": [
                [6, 'desc']
            ], // Default order by "Created At" column (index 6)
        });
    });
</script>
<?php
}
add_action('wp_footer', 'initialize_datatable_script');

function contact_form_data_shortcode() {
    ob_start();
    display_contact_form_data();
    return ob_get_clean();
}
add_shortcode('contact_form_data', 'contact_form_data_shortcode');


// AJAX handler for live search
function mytheme_live_search() {
    $keyword = sanitize_text_field($_GET['keyword']);

    $args = array(
        's' => $keyword,
        'post_type' => 'post', // Only search blog posts (change if needed)
        'posts_per_page' => 5,
    );

    $query = new WP_Query($args);

    if ($query->have_posts()) {
        echo '<ul class="live-search-list">';
        while ($query->have_posts()) {
            $query->the_post();
            echo '<li><a href="' . get_permalink() . '">' . get_the_title() . '</a></li>';
        }
        echo '</ul>';
    } else {
        echo '<p>No results found.</p>';
    }

    wp_die(); // End AJAX
}
add_action('wp_ajax_live_search', 'mytheme_live_search');
add_action('wp_ajax_nopriv_live_search', 'mytheme_live_search');


// ✅ Handle AJAX form submission
add_action('wp_ajax_send_quote_form', 'handle_quote_form');
add_action('wp_ajax_nopriv_send_quote_form', 'handle_quote_form');

function handle_quote_form() {
    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $phone = sanitize_text_field($_POST['phone']);
    $service = sanitize_text_field($_POST['service']);
    $message = sanitize_textarea_field($_POST['message']);

    $to = "sumit@geeshasolutions.com";
    $subject = "New Googel Lead from $name";
    $body = "
        <h3>New Request Details</h3>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Phone:</strong> $phone</p>
        <p><strong>Service:</strong> $service</p>
        <p><strong>Message:</strong><br>$message</p>
    ";
    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        "From: $name <$email>"
    );

    if (wp_mail($to, $subject, $body, $headers)) {
        echo 'success';
    } else {
        echo 'error';
    }

    wp_die(); // required to end AJAX properly
}

add_theme_support('title-tag');


function create_full_credit_form_table() {
    global $wpdb;

    $table = $wpdb->prefix . 'credit_applications';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS $table (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

        company_name VARCHAR(255),
        date DATE,
        address TEXT,
        tel VARCHAR(50),
        incorporation_date DATE,
        city VARCHAR(100),
        state VARCHAR(100),
        postal_code VARCHAR(50),
        fax VARCHAR(50),
        owner_name VARCHAR(255),
        company_website VARCHAR(255),
        account_payable_contact_name VARCHAR(255),
        hst_sales_tax VARCHAR(100),
        annual_sales VARCHAR(100),
        credit_requested VARCHAR(100),

        bank_name VARCHAR(255),
        bank_address TEXT,
        bank_tel VARCHAR(50),
        bank_city VARCHAR(100),
        bank_state VARCHAR(100),
        bank_postal_code VARCHAR(50),

        trade_reference_1 VARCHAR(255),
        email_1 VARCHAR(255),
        tel_1 VARCHAR(50),

        trade_reference_2 VARCHAR(255),
        email_2 VARCHAR(255),
        tel_2 VARCHAR(50),

        trade_reference_3 VARCHAR(255),
        email_3 VARCHAR(255),
        tel_3 VARCHAR(50),

        terms_accepted VARCHAR(10),
        signature TEXT,

        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}
add_action('init', 'create_full_credit_form_table');


add_action('wp_ajax_save_credit_application', 'save_credit_application');
add_action('wp_ajax_nopriv_save_credit_application', 'save_credit_application');

function save_credit_application() {

    global $wpdb;

    $table = $wpdb->prefix . 'credit_applications';

    $wpdb->insert($table, [
        'company_name' => $_POST['company_name'],
        'date' => $_POST['date'],
        'address' => $_POST['address'],
        'tel' => $_POST['tel'],
        'incorporation_date' => $_POST['incorporation_date'],
        'city' => $_POST['city'],
        'state' => $_POST['state'],
        'postal_code' => $_POST['postal_code'],

        'bank_name' => $_POST['bank_name'],
        'bank_address' => $_POST['bank_address'],
        'bank_tel' => $_POST['bank_tel'],
        'bank_city' => $_POST['bank_city'],
        'bank_state' => $_POST['bank_state'],
        'bank_postal_code' => $_POST['bank_postal_code'],

        'trade_reference_1' => $_POST['trade_reference_1'],
        'email_1' => $_POST['email_1'],
        'tel_1' => $_POST['tel_1'],

        'trade_reference_2' => $_POST['trade_reference_2'],
        'email_2' => $_POST['email_2'],
        'tel_2' => $_POST['tel_2'],

        'trade_reference_3' => $_POST['trade_reference_3'],
        'email_3' => $_POST['email_3'],
        'tel_3' => $_POST['tel_3'],

        'terms_accepted' => $_POST['terms_accepted'] ?? 'No',
        'signature' => $_POST['signature'],
    ]);

    $insert_id = $wpdb->insert_id;

    // ✅ Generate PDF + Send Email
    generate_credit_pdf_and_send_mail($insert_id, $_POST);

    wp_send_json_success();
}

function generate_credit_pdf_and_send_mail($id, $data) {

    require_once get_template_directory() . '/dompdf/autoload.inc.php';

    $dompdf = new Dompdf\Dompdf();

    $upload_dir = wp_upload_dir();
    $pdf_dir = $upload_dir['basedir'] . '/credit-pdfs/';

    if (!file_exists($pdf_dir)) {
        wp_mkdir_p($pdf_dir);
    }

    $file_path = $pdf_dir . 'credit_application_' . $id . '.pdf';

    $path = $_SERVER['DOCUMENT_ROOT'] . '/wp-content/uploads/2026/02/logo-white-2.png';

if (!file_exists($path)) {
    die('Logo not found');
}

$type = pathinfo($path, PATHINFO_EXTENSION);
$data_img = file_get_contents($path);
$base64 = 'data:image/' . $type . ';base64,' . base64_encode($data_img);
$subject = 'New Credit Application Submitted - ' . $data['company_name'];
$html = '
<style>
body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 10px;
}

table {
    border-collapse: collapse;
    width: 100%;
}

td {
    border: 1px solid #000;
    padding: 5px;
    vertical-align: top;
}

.no-border {
    border: none;
}

.header-title {
    background-color: #5f7f8f;
    color: #fff;
    font-size: 20px;
    font-weight: bold;
    text-align: center;
    letter-spacing: 1px;
}

.section-title {
    background-color: #e6e6e6;
    font-weight: bold;
}

.label {
    font-weight: bold;
    font-size: 9px;
}

.value {
    font-size: 10px;
}

.small {
    font-size: 8px;
}

</style>

<table>
    <!-- HEADER -->
<tr>
    <td colspan="4" style="padding:0;">
        
        <table style="width:100%; background:#5f7f8f; color:#fff; border-collapse:collapse; table-layout:fixed;">
            <tr>
                
                <!-- Logo + Address -->
                <td style="width:220px; padding:10px; vertical-align:middle; border:none;">
                    
                    <div style="text-align:left;">
                        <img src="'.$base64.'" style="width:130px;"><br>

                        <div style="font-size:5px; margin-top:5px; line-height:1.3;">
                            ROSEMONT BUSINESS CAMPUS - 919 CONESTOGA ROAD BLDG. 3<br>
                            SUITE 215 BRYN MAWR, PA 19010
                        </div>
                    </div>

                </td>

                <!-- Title -->
                <td style="text-align:center; font-size:20px; font-weight:bold; letter-spacing:1px; white-space:nowrap; vertical-align:middle; border:none;">
                    CREDIT APPLICATION
                </td>

                <!-- Spacer -->
                <td style="width:80px; vertical-align:middle; border:none;"></td>

            </tr>
        </table>

    </td>
</tr>
    <!-- GENERAL INFO -->
    <tr>
        <td colspan="3" class="section-title">General Information</td>
        <td><span class="label">Date</span>: '.$data['date'].'</td>
    </tr>

    <tr>
        <td colspan="3">
            <span class="label">Company Name</span>: '.$data['company_name'].'
        </td>
        <td>
            <span class="label">Incorporation Date</span>: '.$data['incorporation_date'].'
        </td>
    </tr>

    <tr>
        <td colspan="3">
            <span class="label">Address</span>: '.$data['address'].'
        </td>
        <td>
            <span class="label">Tel</span>: '.$data['tel'].'
        </td>
    </tr>

    <tr>
        <td>
            <span class="label">City</span>: '.$data['city'].'
        </td>
        <td>
            <span class="label">State</span>: '.$data['province'].'
        </td>
        <td>
            <span class="label">Zip</span>: '.$data['postal_code'].'
        </td>
        <td>
            <span class="label">Fax</span>: '.$data['fax'].'
        </td>
    </tr>

    <tr>
        <td>
            <span class="label">Owner Name</span>: '.$data['owner_name'].'
        </td>
        <td>
            <span class="label">Website</span>: '.$data['company_website'].'
        </td>
        <td colspan="2">
            <span class="label">DUNS #</span>: '.$data['duns_number'].'
        </td>
    </tr>

    <tr>
        <td colspan="2">
            <span class="label">Accounts Payable Contact</span>: '.$data['account_payable_contact_name'].'
        </td>
        <td>
            <span class="label">Tax #</span>: '.$data['hst_sales_tax'].'
        </td>
        <td>
            <span class="label">Annual Sales</span>: '.$data['annual_sales'].'
        </td>
    </tr>

    <!-- BANK INFO -->
    <tr>
        <td colspan="4" class="section-title">Bank Information</td>
    </tr>

    <tr>
        <td colspan="4">
            <span class="label">Bank Name</span>: '.$data['bank_name'].'
        </td>
    </tr>

    <tr>
        <td colspan="3">
            <span class="label">Address</span>: '.$data['bank_address'].'
        </td>
        <td>
            <span class="label">Tel</span>: '.$data['bank_tel'].'
        </td>
    </tr>

    <tr>
        <td><span class="label">City</span>: '.$data['bank_city'].'</td>
        <td><span class="label">State</span>: '.$data['bank_province'].'</td>
        <td><span class="label">Zip</span>: '.$data['bank_postal_code'].'</td>
        <td><span class="label">Fax</span>: '.$data['bank_fax'].'</td>
    </tr>

    <tr>
        <td>
            <span class="label">Contact Name</span>: '.$data['bank_contact_name'].'
        </td>
        <td>
            <span class="label">Account #</span>: '.$data['account_number'].'
        </td>
        <td colspan="2">
            <span class="label">Routing #</span>: '.$data['aba_routing_transit_number'].'
        </td>
    </tr>

    <!-- TRADE REFERENCES -->
    <tr>
        <td colspan="4" class="section-title">Trade References</td>
    </tr>

    <!-- REF 1 -->
    <tr class="section-title">
        <td colspan="2">1. '.$data['trade_reference_1'].'</td>
        <td colspan="2">Email: '.$data['email_address_1'].'</td>
    </tr>

    <tr>
        <td colspan="2">Address: '.$data['address_1'].'</td>
        <td colspan="2">Phone: '.$data['tel_1'].'</td>
    </tr>

    <tr>
        <td colspan="2">City: '.$data['city_1'].'</td>
        <td>State: '.$data['province_1'].'</td>
        <td>Zip: '.$data['postal_code_1'].'</td>
    </tr>


    <!-- Ref 2 -->
    <tr class="section-title">
        <td colspan="2"><strong>2:</strong> '.$data['trade_reference_2'].'</td>
        <td colspan="2"><strong>Email:</strong> '.$data['email_address_2'].'</td>
    </tr>
    <tr>
        <td colspan="2"><strong>Address:</strong> '.$data['address_2'].'</td>
        <td colspan="2"><strong>Phone:</strong> '.$data['tel_2'].'</td>
    </tr>
    <tr>
        <td colspan="2"><strong>City:</strong> '.$data['city_2'].'</td>
        <td><strong>State:</strong> '.$data['province_2'].'</td>
        <td><strong>Zip:</strong> '.$data['postal_code_2'].'</td>
    </tr>


    <!-- Ref 3 -->
    <tr class="section-title">
        <td colspan="2"><strong>3:</strong> '.$data['trade_reference_3'].'</td>
        <td colspan="2"><strong>Email:</strong> '.$data['email_address_3'].'</td>
    </tr>
    <tr>
        <td colspan="2"><strong>Address:</strong> '.$data['address_3'].'</td>
        <td colspan="2"><strong>Phone:</strong> '.$data['tel_3'].'</td>
    </tr>
    <tr>
        <td colspan="2"><strong>City:</strong> '.$data['city_3'].'</td>
        <td><strong>State:</strong> '.$data['province_3'].'</td>
        <td><strong>Zip:</strong> '.$data['postal_code_3'].'</td>
    </tr>

    <!-- DECLARATION -->
    <tr>
        <td colspan="4" style="height:80px;">
            <span class="label">Declaration</span>: 
            I confirm that the above information is accurate and authorize verification.
            <br><br>
            <span class="label">Authorized Signature:</span> '.$data['authorize_signature'].'
        </td>
    </tr>

    <!-- CREDIT DEPT -->
    <tr>
        <td colspan="4" class="section-title">Do Not Write Below, Credit Department Use Only</td>
    </tr>

    <tr>
        <td colspan="2">Attention: '.$data['attention'].'</td>
        <td colspan="2">Date: '.$data['credit_date'].'</td>
    </tr>

    <tr>
        <td colspan="2">Approved: '.$data['credit_amount_approved'].'</td>
        <td colspan="2">Officer: '.$data['signing_officer'].'</td>
    </tr>
    <tr>
        <td colspan="4">
        <h4 style="text-align: center;font-weight: 700;">Cargo Convoy Inc. – Summary of Terms & Conditions</h4>
          <h5 style="text-align: center;margin-bottom: 30px;font-weight: 500;">
            By submitting this credit application, the undersigned (“Customer”) agrees to the following key terms governing business with Cargo Convoy Inc.
          </h5>

            <ol>
            <li style="margin-bottom: 10px;"><strong>Role</strong>: Cargo Convoy Inc. acts solely as a licensed freight broker, arranging transportation through third-party carriers. We are not a motor carrier.</li>

            <li style="margin-bottom: 10px;"><strong> Payment Terms</strong>: All invoices are due within 30 days. Late payments may incur interest and collection fees. Quotes are subject to change based on carrier availability.</li>

            <li style="margin-bottom: 10px;"><strong>Liability</strong>: Cargo Convoy is not liable for shipment loss, delay, or damage. Claims must be filed directly with the carrier within 9 months. Our liability is limited to the brokerage fee earned for the shipment.</li>


            <li style="margin-bottom: 10px;"><strong>Credit Risk</strong>: Credit terms are granted at Cargo Convoy’s discretion. The customer remains responsible for payment, even if a consignee or third party fails to pay.</li>

            <li style="margin-bottom: 10px;"><strong>Shipment Accuracy</strong>: Customers must ensure shipment details (weight, classification, hazardous goods, etc.) are accurate. Incorrect data may result in adjusted charges.</li>

            <li style="margin-bottom: 10px;">Cargo Convoy, as a third-party logistics provider acting solely as an intermediary between the shipper and the carrier, is not liable for any loss, damage, or delay of freight. All claims must be filed directly with the carrier responsible for transportation.</li>

            <li style="margin-bottom: 10px;"> Cancellation & Delays: Last-minute cancellations or delays may result in accessorial charges including TONU, layovers, or detention.</li>

            <li style="margin-bottom: 10px;"> Non-Circumvention: Customers agree not to directly engage any carrier introduced by Cargo Convoy for 12 months. Violation incurs a 25% penalty on related business.</li>
            
            <li style="margin-bottom: 10px;">Platform Use: Any digital tracking tools or shipment data provided by Cargo Convoy are for convenience only and not guaranteed to be accurate or real-time.</li>

            <li style="margin-bottom: 10px;"> Dispute Resolution: Parties agree to attempt resolution through mutual negotiation and mediation prior to legal action. Jurisdiction is Pennsylvania, USA.</li>

           <li><strong>Please note that only the Accounts Receivable team (ar@cargoconvoy.co) at Cargo Convoy Inc. is authorized to issue credit notes. Clients must obtain prior approval before issuing any debit notes. Unapproved debit notes will not be accepted. </strong></li>

            <li><strong>Contact:</strong> support@cargoconvoy.co | +1 610-400-7068 <br> By signing above, the Customer affirms they have reviewed and accepted these terms as a condition for credit approval</li>

          </ol>

            <p style="margin-top:10px; font-size:9px;">

                 I, the undersigned, legally authorized by the company, do declare that the information given by myself is
              to the extent of my knowledge, exact. I authorize your Company and/or any Apent authorized to do so, to
              conduct a full investigation with my Bank and/or trade references for the sole purpose of credit granting.
              I also acknowledge that this credit information will be periodically updated for the purpose of reviewing
              our credit standing. The credit granting remains our Companys prerogative and therefore could be
              cancelled at any time without notice.
            </p>

        </td> 
    </tr>




</table>
';

    $dompdf->loadHtml($html);
    $dompdf->render();

    file_put_contents($file_path, $dompdf->output());

    // ✅ MAIL FUNCTION HERE
$headers = [
    'Content-Type: text/html; charset=UTF-8',
    'Cc: adam@cargoconvoy.co'
];

$sent = wp_mail(
    'credit@cargoconvoy.co',
     $subject,
    'Please find attached PDF.',
    $headers,
    [$file_path]
);

    // Debug
    if (!$sent) {
        error_log('Mail not sent');
    }
}