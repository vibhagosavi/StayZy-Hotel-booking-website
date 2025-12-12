<?php
require('../admin/include/essentials.php');
require('../admin/include/db_config.php');

session_start();
date_default_timezone_set("Asia/Kolkata");

if (!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
    echo 0;
    exit;
}

if (isset($_POST['cancel_booking'])) {
    $frm_data = filteration($_POST);
    $query = "UPDATE `booking_order` SET `booking_status`=?, `refund`=? WHERE `booking_id`=? AND `user_id`=?";
    $values = ['cancelled', 0, $frm_data['booking_id'], $_SESSION['uId']];
    $res = update($query, $values, 'siii');
    echo $res ? 1 : 0;
}
?>
