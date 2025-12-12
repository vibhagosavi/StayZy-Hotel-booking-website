<?php

require('../admin/include/essentials.php');
require('../admin/include/db_config.php');

date_default_timezone_set("Asia/Kolkata");

if(isset($_POST['check_availability'])){
    session_start();

    $frm_data = filteration($_POST);
    $status ="";
    $result ="";

    // check in and out validation

    $today_date = new DateTime(date('Y-m-d'));
    $checkin_date = new DateTime($frm_data['check_in']);
    $checkout_date = new DateTime($frm_data['check_out']);

    if($checkin_date == $checkout_date){
        $status = 'check_in_out_equal';
        $result = json_encode(["status"=>$status]);

    } else if($checkout_date < $checkin_date){
        $status = 'check_out_earlier';
        $result = json_encode(["status"=>$status]);

    } else if($checkin_date < $today_date){
        $status = 'check_in_earlier';
        $result = json_encode(["status"=>$status]);
    }

    if($status!=''){
        echo $result;
        exit;
    }

    // check booking availability

    $tb_query = "SELECT COUNT(*) AS `total_bookings` FROM `booking_order` 
        WHERE booking_status=? AND room_id=?
        AND check_out > ? AND check_in < ?";

    $values = ['Booked', $_SESSION['room']['id'], $frm_data['check_in'], $frm_data['check_out']];

    $tb_fetch = mysqli_fetch_assoc(select($tb_query,$values,'siss'));

    $rq_result = select("SELECT `quantity` FROM `rooms` WHERE id=? ", 
                        [$_SESSION['room']['id']],'i');

    $rq_fetch = mysqli_fetch_assoc($rq_result);

    if(($rq_fetch['quantity'] - $tb_fetch['total_bookings']) <= 0)
    {
        echo json_encode(['status'=>'Unavailable']);
        exit;
    }

    // Calculate payment
    $count_days = date_diff($checkin_date,$checkout_date)->days;
    $payment = $_SESSION['room']['price'] * $count_days;

    // ★ MANDATORY (this was missing)
    $_SESSION['room']['payment'] = $payment;
    $_SESSION['room']['available'] = true;
    $_SESSION['room']['check_in'] = $frm_data['check_in'];
    $_SESSION['room']['check_out'] = $frm_data['check_out'];
    

    echo json_encode([
        'status' => 'available',
        'days' => $count_days,
        'payment' => $payment
    ]);
}

?>
