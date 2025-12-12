<?php
require('admin/include/essentials.php');
require('admin/include/db_config.php');
require('admin/include/mPDF/vendor/autoload.php');

session_start();
if (!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
    redirect('index.php');
}

if (isset($_GET['gen_pdf']) && isset($_GET['id'])) {

    $frm_data = filteration($_GET);
    $id = $frm_data['id'];

    $query = "SELECT bo.*, bd.*, uc.*, bo.datentime AS booking_datentime  
             FROM `booking_order` bo
             INNER JOIN `booking_details` bd ON bo.booking_id = bd.booking_id
             INNER JOIN `user_cred` uc ON bo.user_id = uc.id
             WHERE bo.booking_id = '$id'
             AND ((bo.booking_status='booked' AND bo.arrival=1) 
             OR (bo.booking_status='cancelled') 
             OR (bo.booking_status='pending'))";

    $res = mysqli_query($con, $query);

    if (mysqli_num_rows($res) == 0) {
        redirect('index.php');
        exit;
    }

    $data = mysqli_fetch_assoc($res);

    // Convert Paisa to Rupees
    $amount_rupees = number_format($data['trans_amt'] / 100, 2);


    $checkin_date = date("d-m-Y", strtotime($data['check_in']));
    $checkout_date = date("d-m-Y", strtotime($data['check_out']));


    // Safe Date-time
    if (!empty($data['booking_datentime']) && strtotime($data['booking_datentime'])) {
        $booking_datetime = date("d-m-Y h:i A", strtotime($data['booking_datentime']));
    } else {
        $booking_datetime = 'N/A';
    }

    $table_data = "
    <h2 style='text-align:center;'>BOOKING RECEIPT</h2>
    <table border='1' cellpadding='10' cellspacing='0' width='100%'>
        <tr>
            <td><strong>Order ID:</strong> {$data['order_id']}</td>
            <td><strong>Booking Date & Time:</strong> {$booking_datetime}</td>
        </tr>
        <tr>
            <td colspan='2'><strong>Status:</strong> {$data['booking_status']}</td>
        </tr>
        <tr>
            <td><strong>Name:</strong> {$data['user_name']}</td>
            <td><strong>Email:</strong> {$data['email']}</td>
        </tr>
        <tr>
            <td><strong>Phone No.:</strong> {$data['phonenum']}</td>
            <td><strong>Address:</strong> {$data['address']}</td>
        </tr>
        <tr>
            <td><strong>Room Name:</strong> {$data['room_name']}</td>
            <td><strong>Cost:</strong> ₹{$data['price']} per night</td>
        </tr>
        <tr>
            <td><strong>Check-in:</strong> {$checkin_date}</td> 
            <td><strong>Check-out:</strong> {$checkout_date}</td>
        </tr>";

    if ($data['booking_status'] == 'cancelled') {

        $refund = ($data['refund'] == 1) ? "Amount Refunded" : "Not Yet Refunded";

        $table_data .= "
        <tr>
            <td><strong>Amount Paid:</strong> ₹{$amount_rupees}</td>
            <td><strong>Refund:</strong> {$refund}</td>
        </tr>";

    } elseif ($data['booking_status'] == 'pending') {

        $table_data .= "
        <tr>
            <td><strong>Transaction Amount:</strong> ₹{$amount_rupees}</td>
            <td><strong>Failure:</strong> Your Payment has Failed</td>
        </tr>";

    } else {

        $table_data .= "
        <tr>
            <td><strong>Room No.:</strong> {$data['room_no']}</td>
            <td><strong>Amount Paid:</strong> ₹{$amount_rupees}</td>
        </tr>";
    }

    $table_data .= "</table>";

    $mpdf = new \Mpdf\Mpdf();
    $mpdf->WriteHTML($table_data);
    $mpdf->Output($data['order_id'] . '.pdf', 'D');

} else {
    redirect('index.php');
}
?>
