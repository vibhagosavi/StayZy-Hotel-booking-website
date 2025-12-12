
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php require('include/links.php'); ?>
  <title><?php echo $settings_r['site_title']; ?> - CONFIRM BOOKINGS</title>
 


  <style>
    .h-line {
      width: 150px;
      margin: 0 auto;
      height: 1.7px;
    }
  </style>
</head>

<body class="bg-light">

  <?php require('include/header.php'); ?>



  <?php

  /*
    Check room id from url is present or not 
    Shutdown mode is active or not
    Users is log in or not

  
  */

  if (!isset($_GET['id']) || $settings_r['shutdown'] == true) {
    redirect('rooms.php');
  } else if (!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
    redirect('rooms.php');
  }

  // Filter and get rooms data 
  
  $data = filteration($_GET);
  $room_res = select('SELECT * FROM `rooms` WHERE `id`=? AND `status`=? AND `removed`=?', [$data['id'], 1, 0], 'iii');

  if (mysqli_num_rows($room_res) == 0) {
    redirect('rooms.php');
  }

  $room_data = mysqli_fetch_assoc($room_res);

  $_SESSION['room'] = [
    "id" => $room_data['id'],
    "name" => $room_data['name'],
    "price" => $room_data['price'],
    "payment" => 0,
    "available" => false,
  ];

//   // print_r($_SESSION['room']);
// //   exit;
  $user_res = select('SELECT * FROM `user_cred` WHERE `id`=? LIMIT 1', [$_SESSION['uId']], 'i');
  $user_data = mysqli_fetch_assoc($user_res);

//     ?>
    <div class="container">
     <div class="row">
       <div class="col-12 my-5 mb-4 px-4">
        <h2 class="fw-bold ">CONFIRM BOOKING</h2>
         <div style="font-size: 14px;">
           <a href="index.php" class="text-secondary text-decoration-none">HOME</a>
           <span class="text-secondary"> > </span>
           <a href="rooms.php" class="text-secondary text-decoration-none">ROOMS</a>
           <span class="text-secondary"> > </span>
           <a href="#" class="text-secondary text-decoration-none">CONFIRM</a>

         </div>
       </div> 

       <div class="col-lg-7 col-md-12 px-4 ">
         <?php

        $room_thumb = ROOMS_IMG_PATH . 'thumbnail.jpg';
        $thumb_q = mysqli_query($con, "SELECT * FROM `rooms_images` WHERE `room_id` = '$room_data[id]' AND `thumb` = 1");
        if (mysqli_num_rows($thumb_q) > 0) {
          $thumb_row = mysqli_fetch_assoc($thumb_q);
          $room_thumb = ROOMS_IMG_PATH . $thumb_row['image'];
        }
        echo <<<data
           <diV class="card p-3 shadow-sm rounded">
             <img src='$room_thumb' class='img-fluid rounded mb-3'>
             <h5>$room_data[name]</h5>
             <h6>₹$room_data[price] per night</h6>
           
           </diV>



        data;




        ?>

      </div>

      <div class="col-lg-5 col-md-12 px-4">
        <div class='card mb-4  border-0 shadow-sm rounded-3'>
          <div class="card-body">
            <form action="pay_now.php" method="POST" id="booking_form">
              <h6 class="mb-3">BOOKING DETAILS</h6>
              <div class="row">
                <div class="col-md-6  mb-3">
                  <label class="form-label">Name </label>
                  <input name="name" type="text" value="<?php echo $user_data['name'] ?>"
                    class="form-control shadow-none" required>
                </div>
                <div class="col-md-6  mb-3">
                  <label class="form-label">Phone Number</label>
                  <input name="phonenum" type="number" value="<?php echo $user_data['phonenum'] ?>"
                    class="form-control shadow-none" required>
                </div>
                <div class="col-md-12  mb-3">
                  <label class="form-label ">Address </label>
                  <textarea name="address" class="form-control shadow-none"
                    rows="3"><?php echo $user_data['address'] ?></textarea>
                </div>
                <div class="col-md-6  mb-3">
                  <label class="form-label ">Check-in </label>
                  <input name="checkin" onchange="check_availability()" type="date" class="form-control shadow-none"
                    required>
                </div>
                <div class="col-md-6  mb-4">
                  <label class="form-label ">Check-out </label>
                  <input name="checkout" onchange="check_availability()" type="date" class="form-control shadow-none"
                    required>
                </div>
                <div class="col-12">
                  <div class="spinner-border text-info mb-3 d-none" id="info_loader" role="status">
                    <span class="visually-hidden">Loading...</span>
                  </div>
                  <h6 class="mb-3 text-danger" id="pay_info">Provide check-in and Check-out dates !</h6>
                  <button name="pay_now" id="pay_now" class="btn w-100 text-white custom-bg shadow-none mb-1"
                    disabled>Pay
                    Now</button>
                </div>
              </div>
            </form>
          </div>

        </div>

      </div>






    </div>
  </div>



  <!-- Footer Section -->
  <?php require('include/footer.php'); ?>




<script>
let booking_form = document.getElementById('booking_form');
let info_loader = document.getElementById('info_loader');
let pay_info = document.getElementById('pay_info');
let pay_now = document.getElementById('pay_now');

function check_availability() {

    pay_info.classList.add('d-none');
    info_loader.classList.remove('d-none');
    pay_now.disabled = true;   // ALWAYS disable first

    let checkin_val = booking_form.elements['checkin'].value;
    let checkout_val = booking_form.elements['checkout'].value;

    if (checkin_val && checkout_val) {

        let data = new FormData();
        data.append('check_availability','');
        data.append('check_in', checkin_val);
        data.append('check_out', checkout_val);

        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/confirm_booking.php", true);

        xhr.onload = function () {

            let res = {};
            try {
                res = JSON.parse(this.responseText);
            } catch (e) {
                pay_info.innerText = "Invalid response from server!";
                info_loader.classList.add('d-none');
                pay_info.classList.remove('d-none');
                return;
            }

            console.log(res); // ← DEBUGGING LINE 

            if (res.status === 'check_in_out_equal') {
                pay_info.innerText = 'You cannot check-in and check-out on the same day.';
            }
            else if (res.status === 'check_out_earlier') {
                pay_info.innerText = 'Check-out cannot be earlier than check-in.';
            }
            else if (res.status === 'check_in_earlier') {
                pay_info.innerText = 'Check-in date cannot be earlier than today.';
            }
            else if (res.status === 'Unavailable' || res.status === 'unavailable') {
                pay_info.innerText = 'Room is not available on the selected dates.';
            }
            else if (res.status === 'available') {

                pay_info.innerHTML = 
                    "No. of Days: <b>" + res.days +
                    "</b><br>Total Amount to Pay: <b>₹" + res.payment + "</b>";

                pay_info.classList.replace('text-danger', 'text-dark');

                pay_now.disabled = false;   // IMPORTANT — ENABLE BUTTON
            }

            pay_info.classList.remove('d-none');
            info_loader.classList.add('d-none');
        };

        xhr.send(data);
    }
}


// Attach Razorpay payment once
pay_now.addEventListener('click', function (event) {
    event.preventDefault();
    startPayment();
});



function startPayment() {
    let formData = new FormData();
    formData.append("create_order", "1");

    fetch("pay_now.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {

        if (data.error) {
            alert(data.error);
            return;
        }

        let options = {
            "key": data.key,
            "amount": data.amount,
            "currency": "INR",
            "name": "Hotel Booking",
            "description": "Room Payment",
            "order_id": data.order_id,

            "handler": function (response) {

    // Get user values from form
    let name = booking_form.elements['name'].value;
    let phonenum = booking_form.elements['phonenum'].value;
    let address = booking_form.elements['address'].value;

    let verifyData = new FormData();
    verifyData.append("transactionVerify", "1");
    verifyData.append("payment_id", response.razorpay_payment_id);
    verifyData.append("order_id", response.razorpay_order_id);
    verifyData.append("signature", response.razorpay_signature);


    // Send details to backend
    verifyData.append("name", name);
    verifyData.append("phonenum", phonenum);
    verifyData.append("address", address);

    fetch("pay_now.php", {
        method: "POST",
        body: verifyData
    })
    .then(resp => resp.json())
    .then(finalRes => {

        if (finalRes.status === "success") {
            window.location.href = "pay_status.php?order=" + data.order_id;
        } else {
            alert("Payment failed!");
        }

    })
    .catch(err => {
        console.log(err);
        alert("Server error while verifying payment!");
    });
}

        };

        let rzp = new Razorpay(options);
        rzp.open();
    });
}

  </script>

  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</body>

</html>
