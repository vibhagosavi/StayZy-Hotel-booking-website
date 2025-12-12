<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require('include/links.php');?>
    <title><?php echo $settings_r['site_title'] ?> - ROOMS_DETAILS</title>


    <!-- <style>
        .pop:hover {
            border-top-color: var(--teal) !important;
            transform: scale(1.03);
            transition: all 0.3s;
        }
    </style> -->

</head>


<body class="bg-light">


    <!-- header -->
    <?php require('include/header.php');?>

 <?php 
    // This is the PHP block in rooms_details.php

    if(!isset($_GET['id'])){
        redirect(rooms.php);
    }

    $data = filteration($_GET);

    // FIX: All values are combined into a single array for the $values argument.
    // Query has 3 placeholders: id, status, removed
    // Values array has 3 elements: $data['id'], 1, 0
    // Datatypes string has 3 characters: 'iii'
    $room_res = select(
        "SELECT * FROM `rooms` WHERE `id`=? AND `status`=? AND `removed`=?",
        [$data['id'], 1, 0], // Combined into ONE array
        'iii'
    );

    if(mysqli_num_rows($room_res)==0){
        redirect('rooms.php');
    }

    $room_data = mysqli_fetch_assoc($room_res);

?>


    <div class="my-3 px-4">
        <h2 class="fw-bold h-font text-center">OUR ROOMS</h2>
        <div class="h-line"></div>
        <p class="text-center mt-3">Lorem ipsum dolor, sit amet consectetur adipisicing elit. <br>Voluptatum, error
            provident! Iure voluptatum harum consequatur ab nulla quasi tempore voluptas?</p>
    </div>

    <div class="container">
        <div class="row align-items-start">

            <div class="col-12 my-5 mb-4 px-4">
                <h2 class="fw-bold mb-2"><?php echo $room_data['name'] ?></h2>
                <div style="font-size: 14px;">
                    <a href="index.php" class="text-secondary text-decoration-none">HOME</a>
                    <span class="text-secondary"> > </span>
                    <a href="rooms.php" class="text-secondary text-decoration-none">ROOMS</a>
                </div>
            </div>

            <div class="col-lg-7 col-md-12 px-4">
                <div id="roomCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <?php
                            // get thumbnail of image
                                $room_img = ROOMS_IMG_PATH."thumbnail.jpg";
                                $img_q = mysqli_query($con,"SELECT * FROM `rooms_images` 
                                WHERE `room_id`='$room_data[id]'");

                                if(mysqli_num_rows($img_q)>0)
                                {
                                    $active_class = 'active';

                                    while($img_res = mysqli_fetch_assoc($img_q))
                                    {
                                         echo"
                                        <div class='carousel-item $active_class'>
                                        <img src='".ROOMS_IMG_PATH.$img_res['image']."' class='d-block w-100 rounded'>
                                        </div>
                                        ";
                                        $active_class='';
                                    }
 
                                }
                                else{
                                    echo " <div class='carousel-item active'>
                                    <img src='$room_img' class='w-100'>
                                    </div>";
                                }

                        
                        ?>
                        
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#roomCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#roomCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>

            <div class="col-lg-5 col-md-12 px-4">
                <div class="card mb-2 border-0 shadow-none rounded-3">
                    <div class="card-body">
                        <?php

                            echo<<<price
                                <h4>₹$room_data[price] per night</h4>
                            price;

                            $rating_q = "SELECT AVG(rating) AS `avg_rating` FROM  `rating_review`
                            WHERE `room_id`='$room_data[id]' ORDER BY `sr_no` DESC LIMIT 20";

                                $rating_res = mysqli_query($con, $rating_q);
                                $rating_fetch = mysqli_fetch_assoc($rating_res);

                                $rating_data = "";

                                if ($rating_fetch['avg_rating'] != NULL) {
                                for ($i = 1; $i <= $rating_fetch['avg_rating']; $i++) {
                                    $rating_data .= " <i class='bi bi-star-fill text-warning'></i>";
                                }
                                }


                                echo <<<rating
                                <div class="rating">
                                    $rating_data
                                </div>
                                rating;


                        // get features room
                        $fea_q = mysqli_query($con,"SELECT f.name FROM `features` f 
                        INNER JOIN `rooms_features` rfea ON f.id = rfea.features_id 
                        WHERE rfea.room_id = '$room_data[id]'");


                        $features_data = "";
                        while($fea_row = mysqli_fetch_assoc($fea_q)){
                            $features_data .= " <span class='badge rounded-pill bg-light text-dark mb-3 text-wrap mb-1 me-1'>
                                $fea_row[name]
                            </span>";
                        }

                        // echo $features_data;
                        echo<<<features
                        <div class="mb-1">
                            <h6 class="mb-1">Features</h6>
                            $features_data  
                        </div>
                        features;

                         //get facilities room
                        $fac_q = mysqli_query($con, "SELECT f.name FROM `facilities` f 
                        INNER JOIN `rooms_facilities` rfac ON f.id = rfac.facilities_id 
                        WHERE rfac.room_id = '$room_data[id]'");


                        $facilities_data = "";
                        while($fac_row = mysqli_fetch_assoc($fac_q)){
                        $facilities_data .= " <span class='badge rounded-pill bg-light text-dark mb-3 text-wrap mb-1 me-1'>
                            $fac_row[name]
                        </span>";
                        }

                         // echo $facilities;
                        echo<<<facilities
                            <div class="mb-1">
                            <h6 class="mb-1">Facilities</h6>
                            $facilities_data  
                            </div>
                        facilities;


                        echo<<<guests
                            <div class="facilities">
                                <h6 class="mb-1">Guests</h6>
                                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base">
                                    $room_data[adult] Adults
                                </span>
                                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base">
                                $room_data[children] Children
                                </span>
                            </div>
                        guests;

                       echo<<<area
                            <div class="mb-1">
                                <h6 class="mb-1">Area</h6>
                                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base">
                                    $room_data[area] sq.ft.
                                </span>
                            </div>
                        area;

                    $book_btn = "";
                    if(!$settings_r['shutdown']){
                        $login = 0;
                        if (isset($_SESSION['login']) && $_SESSION['login'] == true) {
                            $login = 1;
                        }
                       echo<<<book
                            <button onclick='checkLoginToBook($login,$room_data[id])' class="btn w-100 text-white custom-bg shadow-none mb-1">Book Now</button>
                        book;
                    }

                        

                        ?>
                    </div>
                </div>
            </div>

            <div class="col-12 mt-4 px-4">
                <div class="mb-5">
                    <h5>Description</h5>
                    <p>
                        <?php
                            echo $room_data['description']
                        ?>
                    </p>
                </div>
                <div>
                    <h5 class="mb-3">Reviews & Ratings</h5>
                      <?php
                            $review_q = "SELECT rr.*,uc.name AS uname, uc.profile, r.name AS rname FROM `rating_review` rr 
                                        INNER JOIN `user_cred` uc ON rr.user_id=uc.id
                                        INNER JOIN `rooms` r ON rr.room_id=r.id
                                        WHERE rr.room_id = '$room_data[id]'
                                        order by `sr_no` DESC LIMIT 15";
                            $data = mysqli_query($con, $review_q);
                            $img_path = USERS_IMG_PATH;

                            if (mysqli_num_rows($data) == 0) {
                                echo 'No reviews yet';
                            } else {
                                // $i = 1;
                                while ($row = mysqli_fetch_assoc($data)) {
                                $stars = "<i class='bi bi-star-fill text-warning'></i> ";
                                for ($i = 1; $i < $row['rating']; $i++) {
                                    $stars .= " <i class='bi bi-star-fill text-warning'></i>";
                                }

                                echo <<<reviews

                                        <div class='mb-4'>
                                        <div class=" d-flex align-items-center mb-2">
                                            <img src="$img_path$row[profile]" loading="lazy" width="30px">
                                            <h6 class="m-0 ms-2 ">$row[uname]</h6>
                                        </div>
                                        <p class="mb-1">
                                        $row[review]
                                        </p>
                                        <div>
                                        $stars
                                        </div>
                                        </div>



                                    reviews;
                                }

                            }
                            ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>


    <!-- footer -->
    <?php require('include/footer.php');?>
    <!-- footer -->







</body>


</html>