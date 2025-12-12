<?php
require('../admin/include/essentials.php');
require('../admin/include/db_config.php');
session_start();
date_default_timezone_set("Asia/Kolkata");

if (!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
    redirect('../index.php');
}

if (isset($_POST['review_form'])) {

    $frm_data = filteration($_POST);

    // 1️⃣ Insert review first
    $ins_query = "INSERT INTO rating_review
                  (booking_id, room_id, user_id, rating, review) 
                  VALUES (?,?,?,?,?)";
    $ins_values = [
        $frm_data['booking_id'],
        $frm_data['room_id'],
        $_SESSION['uId'],
        $frm_data['rating'],
        $frm_data['review']
    ];

    $ins_result = insert($ins_query, $ins_values, 'iiiis');

    if ($ins_result != 1) {
        echo 0;  // Insert failed
        exit;
    }

    // 2️⃣ Then update booking table
    $upd_query = "UPDATE booking_order
                  SET rate_review = ?
                  WHERE booking_id = ? AND user_id = ?";
    $upd_values = [1, $frm_data['booking_id'], $_SESSION['uId']];

    $upd_result = update($upd_query, $upd_values, 'iii');

    if ($upd_result == 1) {
        echo 1; // SUCCESS
    } else {
        echo 0;
    }
}
?>
