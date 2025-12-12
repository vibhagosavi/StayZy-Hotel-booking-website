<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require('../include/essentials.php');
require('../include/db_config.php');
adminLogin();


/* -------------------- GET BOOKINGS -------------------- */

if(isset($_POST['get_booking'])){
    $frm_data = filteration($_POST);

    $query = "SELECT bo.*, bd.* FROM booking_order bo  
              INNER JOIN booking_details bd ON bo.booking_id = bd.booking_id
              WHERE (bo.order_id LIKE ? OR bd.phonenum LIKE ? OR bd.user_name LIKE ? )
              AND bo.booking_status = ? 
              AND bo.arrival = ?
              ORDER BY bo.booking_id ASC";

    $res = select($query,
        ["%$frm_data[search]%", "%$frm_data[search]%", "%$frm_data[search]%", 'booked', 0],
        'sssss'
    );

    $i = 1;
    $table_data = "";

    if(mysqli_num_rows($res) == 0){
        echo "<b>No Data Found</b>";
        exit;
    }

    while($data = mysqli_fetch_assoc($res)){
        
        $date = date("d-m-Y", strtotime($data['datentime']));
        $checkin_date = date("d-m-Y", strtotime($data['check_in']));
        $checkout_date = date("d-m-Y", strtotime($data['check_out']));

        $table_data .= "
        <tr>
            <td>$i</td>
            <td>
                <span class='badge bg-primary'>Order ID: $data[order_id]</span><br>
                <b>Name:</b> $data[user_name]<br>
                <b>Phone No.:</b> $data[phonenum]
            </td>
            <td>
                <b>Room:</b> $data[room_name]<br>
                <b>Price:</b> ₹$data[price]
            </td>
            <td>
                <b>Check in:</b> $checkin_date<br>
                <b>Check out:</b> $checkout_date<br>
                <b>Paid:</b> ₹$data[total_pay]<br>
                <b>Date:</b> $date
            </td>
            <td>
                <button type='button' onclick='assign_room($data[booking_id])' 
                    class='btn text-white btn-sm fw-bold custom-bg shadow-none' 
                    data-bs-toggle='modal' data-bs-target='#assign-room'>
                    <i class='bi bi-check2-square'></i> Assign Rooms
                </button>
                <br>
                <button type='button' onclick='cancel_booking($data[booking_id])' 
                    class='btn btn-outline-danger bg-danger text-white mt-2 btn-sm fw-bold shadow-none'>
                    <i class='bi bi-trash'></i> Cancel Booking
                </button>
            </td>
        </tr>
        ";
        $i++;
    }

    echo $table_data;
    exit;
}



/* -------------------- ASSIGN ROOM -------------------- */
if (isset($_POST['assign_room'])) 
{
    $frm_data = filteration($_POST);

    $query = "UPDATE `booking_order` bo 
          INNER JOIN `booking_details` bd ON bo.booking_id = bd.booking_id 
          SET bo.arrival = ?, bd.room_no = ? 
          WHERE bo.booking_id = ?";
    $values = [1, $frm_data['room_no'], $frm_data['booking_id']];
    $res = update($query, $values, 'isi'); // i=arrival, s=room_no, i=booking_id


    // $values = [1,0,$frm_data['room_no'],$frm_data['booking_id']];
    // $res = update($query ,$values,'iisi');

    echo ($res==2) ? 1 : 0; // IT will update 2 rows so it will return 2

}



/* -------------------- CANCEL BOOKING -------------------- */

if(isset($_POST['cancel_booking'])){
    $booking_id = $_POST['booking_id'];

    $q1 = "UPDATE booking_order SET booking_status='cancelled' WHERE booking_id=?";
    $stmt1 = mysqli_prepare($con, $q1);
    mysqli_stmt_bind_param($stmt1, "i", $booking_id);
    $res1 = mysqli_stmt_execute($stmt1);

    if($res1){
        echo "1";
    } else {
        echo mysqli_error($con);
    }
    exit;
}

?>
