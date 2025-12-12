<?php
require('admin/include/db_config.php');
require('admin/include/essentials.php');
require('include/razorpay-php-master/Razorpay.php');

use Razorpay\Api\Api;

session_start();
header('Content-Type: application/json');

// -------------------------------------------
//  RAZORPAY API KEYS (CHANGE TO YOUR REAL KEYS)
// -------------------------------------------
$api_key    = 'rzp_test_Rn7Qbbc7yIMd3G';          
$api_secret = 'NagepQD7OlIOMfL2UReoUpDm';         

/* ============================================================
    1. CREATE ORDER → CALLED FROM startPayment() IN JS
============================================================ */
if (isset($_POST['create_order'])) {

    if (!isset($_SESSION['room']['payment']) || $_SESSION['room']['payment'] <= 0) {
        echo json_encode(['error' => 'Invalid payment amount']);
        exit;
    }

    $api = new Api($api_key, $api_secret);

    $amount = $_SESSION['room']['payment'] * 100;

    $order = $api->order->create([
        'receipt'  => 'BOOKING_' . $_SESSION['uId'] . '_' . rand(1111, 99999),
        'amount'   => $amount,
        'currency' => 'INR'
    ]);

    echo json_encode([
        'order_id' => $order['id'],
        'amount'   => $order['amount'],
        'key'      => $api_key
    ]);
    exit;
}


/* ============================================================
    2. VERIFY TRANSACTION + INSERT BOOKING DETAILS
============================================================ */
if (isset($_POST['transactionVerify'])) {

    $payment_id = $_POST['payment_id'] ?? '';
    $order_id   = $_POST['order_id'] ?? '';
    $signature  = $_POST['signature'] ?? '';

    // Basic validation
    if($payment_id == '' || $order_id == '' || $signature == ''){
        echo json_encode(['status' => 'failed', 'error'=>'missing_params']);
        exit;
    }

    // verify signature
    $generated_signature = hash_hmac('sha256', $order_id . "|" . $payment_id, $api_secret);

    if ($generated_signature !== $signature) {
        echo json_encode(['status' => 'failed', 'error'=>'signature_mismatch']);
        exit;
    }

    $user_name = $_POST['name'] ?? ($_SESSION['uName'] ?? '');
    $user_phone = $_POST['phonenum'] ?? ($_SESSION['uPhone'] ?? '');
    $address = $_POST['address'] ?? '';

    // Razorpay amount in paise
    $paid_amount = intval($_SESSION['room']['payment']) * 100;

    $trans_msg = "Payment Successful";

    // --- INSERT INTO booking_order ---
    $q1 = "INSERT INTO booking_order
    (user_id, room_id, check_in, check_out, order_id, trans_id, trans_status, trans_amt, booking_status, arrival, trans_resp_msg)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $insert_q1 = insert($q1, [
        intval($_SESSION['uId']),
        intval($_SESSION['room']['id']),
        $_SESSION['room']['check_in'],
        $_SESSION['room']['check_out'],
        $order_id,
        $payment_id,
        "Success",
        $paid_amount,
        "Booked",   // use capital B to match your availability checks
        0,
        $trans_msg
    ], "iisssssisis");   // <-- CORRECT: 11 chars, matches 11 params

    if(!$insert_q1){
        echo json_encode(["status"=>"db_order_error","error"=>mysqli_error($con)]);
        exit;
    }

    $booking_id = mysqli_insert_id($con);

    // --- INSERT INTO booking_details ---
    $q2 = "INSERT INTO booking_details
    (booking_id, room_name, price, total_pay, room_no, user_name, phonenum, address)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $insert_q2 = insert($q2, [
        $booking_id,
        $_SESSION['room']['name'],
        $_SESSION['room']['price'],
        $_SESSION['room']['payment'],
        "",
        $user_name,
        $user_phone,
        $address
    ], "ississss");

    if(!$insert_q2){
        echo json_encode(["status"=>"db_details_error","error"=>mysqli_error($con)]);
        exit;
    }

    // Clear session after successful DB insert
    unset($_SESSION['room']);

    echo json_encode(['status' => 'success']);
    exit;
}


?>
