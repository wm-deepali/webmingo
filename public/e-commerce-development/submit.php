<?php
/**
 * submit.php
 * Common AJAX endpoint for BOTH forms on the e-commerce-development landing page:
 *   1) Quick Quote form (top)      -> form_type = quick_quote
 *   2) Full Consultation form      -> form_type = consultation
 *
 * Saves the lead into the NEW CRM (`leads` + `lead_activities` tables, see db.php).
 * Thank-you SMS and admin email are unchanged.
 * Always returns JSON { success: true/false, message: '...' }.
 */

error_reporting(0);
ini_set('display_errors', '0');

// Keep this the same as 'timezone' in the new Laravel config/app.php
date_default_timezone_set('Asia/Kolkata');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require 'db.php';
require 'config.php';
require 'device_helper.php';

header('Content-Type: application/json');

function respond($success, $message = '', $extra = [])
{
    echo json_encode(array_merge(['success' => $success, 'message' => $message], $extra));
    exit;
}

/** trim; empty string => null (for nullable DB columns) */
function nn($value)
{
    $value = trim((string) $value);

    return $value === '' ? null : $value;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Invalid request');
}

/* ---------------- Honeypot (hidden field, humans never fill it) ----------------
   The page posts its honeypot value under the name "website" (and neither form has a real
   Website field), so any non-empty "website" / "website_hp" means a bot. */
if (!empty($_POST['website_hp']) || !empty($_POST['website'])) {
    respond(false, 'Invalid submission');
}

/* ---------------- form_type ---------------- */
$form_type = ($_POST['form_type'] ?? '') === 'quick_quote' ? 'quick_quote' : 'consultation';
$form_type_label = $form_type === 'quick_quote' ? 'Quick Quote' : 'Consultation Form';

/* ---------------- Lead source is fixed for this endpoint ---------------- */
$lead_source = 'Website';

/* ---------------- Raw inputs (existing form fields) ---------------- */
$full_name = trim($_POST['full_name'] ?? '');
$mobile = trim($_POST['mobile'] ?? '');
$industry = trim($_POST['industry'] ?? '');

/* ---------------- Optional lead-detail fields (stored if the forms ever send them) ---------------- */
$business_name = trim($_POST['business_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$address = trim($_POST['address'] ?? '');
$state = trim($_POST['state'] ?? '');   // new CRM stores state / city as ids
$city = trim($_POST['city'] ?? '');
$details = trim($_POST['details'] ?? '');

$country_code = '91'; // page only targets India
$service_id = 'E-Commerce Website Development';
$package = 'E-Commerce Website @ 24,999/-';

/* ---------------- Name validation ---------------- */
if (mb_strlen($full_name) < 3 || !preg_match('/^[\p{L}\s.\']{3,60}$/u', $full_name)) {
    respond(false, 'Please enter a valid name');
}

/* ---------------- Mobile validation (STRICT — India, 10 digit, starts 6-9) ---------------- */
if (!preg_match('/^[6-9]\d{9}$/', $mobile)) {
    respond(false, 'Please enter a valid 10-digit mobile number');
}
// block obvious fake numbers: all same digit, or common sequential patterns
if (preg_match('/^(\d)\1{9}$/', $mobile) || in_array($mobile, ['1234567890', '0123456789', '9876543210'])) {
    respond(false, 'Please enter a valid mobile number');
}

/* ---------------- Industry validation (must match dropdown options) ---------------- */
$allowed_industries = [
    'Clothing & Fashion',
    'Groceries & Food',
    'Electronics & Hardware',
    'Jewellery & Luxury',
    'Manufacturing / Wholesale',
    'Beauty, Cosmetics & Personal Care',
    'Footwear & Leather Goods',
    'Handicraft',
    'Rugs & Carpets',
    'Footwear, Bags & Accessories',
    'Home Decor & Furniture',
    'Other Business',
];
if (!in_array($industry, $allowed_industries, true)) {
    respond(false, 'Please select your business type');
}

/* ---------------- Optional email format check (only if provided) ---------------- */
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(false, 'Please enter a valid email address');
}

$deviceInfo = getDeviceAndBrowser();

/* ---------------- Insert lead + timeline entry into the new CRM ---------------- */
$now = date('Y-m-d H:i:s');
$business_name_v = nn($business_name);
$email_v = nn($email);
$address_v = nn($address);
$details_v = nn($details);
$state_id = ($state !== '' && ctype_digit($state)) ? (int) $state : null;
$city_id = ($city !== '' && ctype_digit($city)) ? (int) $city : null;

$parts = ["Lead created ({$lead_source}, {$form_type_label}).", "Package: {$package}.", "Service: {$service_id}."];
$device = implode(' / ', array_filter([trim($deviceInfo['device'] ?? ''), trim($deviceInfo['browser'] ?? '')]));
if ($device !== '') {
    $parts[] = "Device: {$device}.";
}
$activity_note = implode(' ', $parts);

try {
    mysqli_begin_transaction($conn);

    $stmt = mysqli_prepare($conn, "INSERT INTO leads
        (lead_source, form_type, full_name, business_name, email, country_code, mobile, mobile_verified,
         website, industry, address, state, city, details, status, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, 0, NULL, ?, ?, ?, ?, ?, 'New Lead', ?, ?)");

    mysqli_stmt_bind_param(
        $stmt,
        'sssssssssiisss',
        $lead_source, $form_type, $full_name, $business_name_v, $email_v, $country_code, $mobile,
        $industry, $address_v, $state_id, $city_id, $details_v, $now, $now
    );
    mysqli_stmt_execute($stmt);
    $insert_id = mysqli_stmt_insert_id($stmt);
    mysqli_stmt_close($stmt);

    $stmt = mysqli_prepare($conn, "INSERT INTO lead_activities
        (lead_id, type, to_value, note, created_at, updated_at)
        VALUES (?, 'created', 'New Lead', ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'isss', $insert_id, $activity_note, $now, $now);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    mysqli_commit($conn);
} catch (Throwable $e) {
    @mysqli_rollback($conn);
    error_log('e-commerce-development/submit.php: ' . $e->getMessage());
    respond(false, 'Something went wrong. Please try again.');
}

/* ---------------- Thank-you SMS (same template as before) + Admin Email ---------------- */
sendThankumsgwebmingo($mobile, $full_name);
sendAdminEmail($full_name, $mobile, $service_id, $industry, $form_type_label);

/* ---------------- Session flag used by thank-you.php ---------------- */
$_SESSION['form_submitted'] = true;
$_SESSION['form_data'] = [
    'enquiry_id' => $insert_id,
    'service_id' => $service_id,
    'full_name' => $full_name,
    'mobile' => $mobile,
    'industry' => $industry,
    'lead_source' => $lead_source,
    'form_type' => $form_type_label,
];

respond(true, 'OK', ['enquiry_id' => $insert_id]);

/* =========================================================
   Helper functions (unchanged)
========================================================= */

function sendThankumsgwebmingo($mobile_number, $name)
{
    $message = "Thank You! for Contacting Web Mingo - Website Designing, Mobile Applications, and Digital Marketing Service provider. Call / WhatsApp at +91-7607770184";
    sendSMS($mobile_number, $message, '1307169726114712985', '1301160576431389865');
}

function sendSMS($mobile_number, $message, $dlt_id, $pe_id)
{
    $authkey = '133780AWLy8zZpC690b124aP1';
    $url = "http://sms.webmingo.in/api/sendhttp.php?";
    $params = [
        'authkey' => $authkey,
        'mobiles' => $mobile_number,
        'sender' => 'WMINGO',
        'message' => urlencode($message),
        'route' => '4',
        'country' => '91'
    ];
    foreach ($params as $key => $val) {
        $url .= $key . '=' . $val . '&';
    }
    $url .= "DLT_TE_ID=$dlt_id&PE_ID=$pe_id";
    $url = rtrim($url, "&");

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_exec($ch);
    curl_close($ch);
}


function sendAdminEmail($name, $mobile, $service, $industry, $form_type_label)
{
    $name = htmlspecialchars($name);
    $mobile = htmlspecialchars($mobile);
    $service = htmlspecialchars($service);
    $industry = htmlspecialchars($industry);
    $form_type_label = htmlspecialchars($form_type_label);

    $adminEmail = "business@webmingo.com";
    $subject = "New Enquiry Received — {$form_type_label}";
    $message = "
    <html><head><title>$subject</title></head>
    <body>
      <h3>New Enquiry Received</h3>
      <p><b>Lead Source:</b> Website</p>
      <p><b>Form Type:</b> $form_type_label</p>
      <p><b>Name:</b> $name</p>
      <p><b>Mobile:</b> $mobile</p>
      <p><b>Service:</b> $service</p>
      <p><b>Industry:</b> $industry</p>
    </body></html>
    ";

    $headers = "From: WEBMINGO <business@webmingo.com>\r\n";
    $headers .= "Reply-To: business@webmingo.com\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    return @mail($adminEmail, $subject, $message, $headers);
}