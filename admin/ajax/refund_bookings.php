<?php
ob_start();
require('../include/db_config.php');
require('../include/essentials.php');

adminLogin();

// ----------------------------
// FETCH BOOKINGS
// ----------------------------
if (isset($_POST['get_booking'])) {
    $frm_data = filteration($_POST);
    $search = $frm_data['search'] ?? "";

    $query = "SELECT bo.*, bd.*
              FROM booking_order bo
              INNER JOIN booking_details bd ON bo.booking_id = bd.booking_id
              WHERE (
                bo.order_id LIKE ? OR
                bd.phonenum LIKE ? OR
                bd.user_name LIKE ?
              )
              AND bo.booking_status='cancelled'
              AND (bo.refund IS NULL OR bo.refund=0)
              ORDER BY bo.booking_id ASC";

    $s = "%$search%";
    $res = select($query, [$s, $s, $s], "sss");

    if (!mysqli_num_rows($res)) {
        echo "<tr><td colspan='5' class='text-center fw-bold text-danger'>No Data Found</td></tr>";
        exit;
    }

    $i = 1;
    while ($data = mysqli_fetch_assoc($res)) {
        $refund_amt = number_format(($data['trans_amt'] ?? 0) / 100, 2);
        $checkin = date("d-m-Y", strtotime($data['check_in']));
        $checkout = date("d-m-Y", strtotime($data['check_out']));
        $date = date("d-m-Y", strtotime($data['datentime']));

        echo "
        <tr>
            <td>$i</td>
            <td>
                <span class='badge bg-primary'>Order: $data[order_id]</span><br>
                <b>Name:</b> $data[user_name]<br>
                <b>Phone:</b> $data[phonenum]
            </td>
            <td>
                <b>$data[room_name]</b><br>
                <b>Check-in:</b> $checkin <br>
                <b>Check-out:</b> $checkout <br>
                <b>Date:</b> $date
            </td>
            <td><b>₹ $refund_amt</b></td>
            <td>
                
                <button 
                class='btn btn-success btn-sm' 
                onclick='refund_booking({$data["booking_id"]})'>
                Refund
                </button>

            </td>
        </tr>
        ";
        $i++;
    }

    exit;
}







// ----------------------------
// PROCESS REFUND
// ----------------------------
if (isset($_POST['refund_booking'])) {
    $frm_data = filteration($_POST);
    $bid = $frm_data['booking_id'] ?? 0;

    if (!$bid) {
        echo "0";
        exit;
    }

    $q = "UPDATE booking_order SET refund=1 WHERE booking_id=? LIMIT 1";
    $res = update($q, [$bid], "i");

    echo $res ? "1" : "0";
    exit;
}

?>