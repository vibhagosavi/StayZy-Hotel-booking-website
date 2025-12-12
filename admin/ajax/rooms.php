<?php

require('../include/db_config.php');
require('../include/essentials.php');
adminLogin();





// ADD ROOM
if (isset($_POST['add_room'])) {

    $name = $_POST['name'];
    $area = $_POST['area'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $adult = $_POST['adult'];
    $children = $_POST['children'];
    $desc = $_POST['desc'];

    $features = json_decode($_POST['features'], true);
    $facilities = json_decode($_POST['facilities'], true);

    $q1 = "INSERT INTO `rooms` (`name`, `area`, `price`, `quantity`, `adult`, `children`, `description`)
           VALUES (?, ?, ?, ?, ?, ?, ?)";

    $values = [$name, $area, $price, $quantity, $adult, $children, $desc];

    $room_id = insert($q1, $values, 'siiiiss');

    if (!$room_id) {
        echo "Room insert failed";
        exit;
    }



    // Insert features
    foreach ($features as $f) {
        insert("INSERT INTO `rooms_features` (`room_id`, `features_id`) VALUES (?, ?)", [$room_id, $f], 'ii');
    }



    // Insert facilities
    foreach ($facilities as $fc) {
        insert("INSERT INTO `rooms_facilities` (`room_id`, `facilities_id`) VALUES (?, ?)", [$room_id, $fc], 'ii');
    }

    echo 1;
}




// GET ALL ROOMS
if (isset($_POST['get_all_rooms'])) {

    $res = select("SELECT * FROM `rooms` WHERE `removed`=?",[0],'i');
    $i = 1;
    $data = "";

    while ($row = mysqli_fetch_assoc($res)) {

        $status = ($row['status'] == 1)
            ? "<button onclick='toggle_status($row[id],0)' class='btn btn-dark btn-sm shadow-none'>active</button>"
            : "<button onclick='toggle_status($row[id],1)' class='btn btn-warning btn-sm shadow-none'>inactive</button>";

        $data .= "
            <tr class='align-middle'>
                <td>$i</td>
                <td>$row[name]</td>
                <td>$row[area] sq. ft.</td>
                <td>
                    <span class='badge rounded-pill bg-light text-dark'>Adult: $row[adult]</span><br>
                    <span class='badge rounded-pill bg-light text-dark'>Children: $row[children]</span>
                </td>
                <td>₹$row[price]</td>
                <td>$row[quantity]</td>
                <td>$status</td>
                <td>
                    <button onclick='edit_details($row[id])' type='button' 
                        class='btn btn-primary shadow-none btn-sm actionbtn' data-bs-toggle='modal' data-bs-target='#edit-room'>
                        <i class='bi bi-pencil-square mb-3'></i>
                    </button>
                    <button onclick=\"room_images($row[id],'$row[name]')\" type='button' 
                        class='btn btn-info shadow-none btn-sm actionbtn' data-bs-toggle='modal' data-bs-target='#room-images'>
                        <i class='bi bi-image mb-3'></i>
                    </button>
                    <button onclick='remove_room($row[id])' type='button' 
                        class='btn btn-danger shadow-none btn-sm actionbtn' data-bs-toggle='modal'>
                        <i class='bi bi-trash mb-3'></i>
                    </button>
                </td>
            </tr>
        ";
        $i++;
    }

    echo $data;
}




// GET ROOM DETAILS FOR EDIT
if(isset($_POST['get_room'])){
    $room_id = $_POST['get_room'];

    $res1 = select("SELECT * FROM `rooms` WHERE `id`=?", [$room_id], 'i');
    $roomdata = mysqli_fetch_assoc($res1);

    //  Remove any filteration on description
    $roomdata['description'] = $roomdata['description']; // raw, no filteration

    $res2 = select("SELECT * FROM `rooms_features` WHERE `room_id`=?", [$room_id], 'i');
    $res3 = select("SELECT * FROM `rooms_facilities` WHERE `room_id`=?", [$room_id], 'i');

    $features = []; $facilities = [];
    while($row = mysqli_fetch_assoc($res2)) $features[] = (int)$row['features_id'];
    while($row = mysqli_fetch_assoc($res3)) $facilities[] = (int)$row['facilities_id'];

    echo json_encode([
        "roomdata" => $roomdata,
        "features" => $features,
        "facilities" => $facilities
    ]);
    exit;
}




// EDIT ROOM DETAILS
if(isset($_POST['edit_room'])){
    

    $frm_data = $_POST;
    $room_id = (int)$frm_data['room_id'];
    $name = $frm_data['name'];
    $area = (int)$frm_data['area'];
    $price = (int)$frm_data['price'];
    $quantity = (int)$frm_data['quantity'];
    $adult = (int)$frm_data['adult'];
    $children = (int)$frm_data['children'];
    $desc = $frm_data['desc']; 

    // Decode features and facilities
    $features = isset($_POST['features']) ? json_decode($_POST['features'], true) : [];
    $facilities = isset($_POST['facilities']) ? json_decode($_POST['facilities'], true) : [];
    
    if(!is_array($features)) $features = [];
    if(!is_array($facilities)) $facilities = [];

    // 1. Update rooms table
    $q1 = "UPDATE `rooms` SET `name`=?, `area`=?, `price`=?, `quantity`=?, `adult`=?, `children`=?, `description`=? WHERE `id`=?";
    $values = [
        $name, $area, $price, $quantity,
        $adult, $children, $desc, $room_id
    ];
    // Datatypes: s i i i i i s i
    
    // Check if update was successful (should return 1 if changes were made, or 0 if no changes/failure)
    if(update($q1, $values, 'siiiiisi') === false){
         // If your update function dies on failure, this check might be redundant, 
         // but if it returns 0 or false, this catches it.
         echo 0; exit;
    }

    // 2. Delete old features/facilities
    if(delete("DELETE FROM `rooms_features` WHERE `room_id`=?", [$room_id], 'i') === false){
        echo 0; exit;
    }
    if(delete("DELETE FROM `rooms_facilities` WHERE `room_id`=?", [$room_id], 'i') === false){
        echo 0; exit;
    }

    // 3. Insert new features
    if(count($features) > 0){
        $stmt_f = mysqli_prepare($con, "INSERT INTO `rooms_features`(`room_id`,`features_id`) VALUES(?,?)");
        if (!$stmt_f) { echo 0; exit; } // Handle prepare failure
        
        foreach($features as $f){
            $f = (int)$f;
            if (!mysqli_stmt_bind_param($stmt_f, 'ii', $room_id, $f) || !mysqli_stmt_execute($stmt_f)) {
                 echo 0; exit;
            }
        }
        mysqli_stmt_close($stmt_f);
    }

    // 4. Insert new facilities
    if(count($facilities) > 0){
        $stmt_fc = mysqli_prepare($con, "INSERT INTO `rooms_facilities`(`room_id`,`facilities_id`) VALUES(?,?)");
        if (!$stmt_fc) { echo 0; exit; } // Handle prepare failure
        
        foreach($facilities as $fc){
            $fc = (int)$fc;
            if (!mysqli_stmt_bind_param($stmt_fc, 'ii', $room_id, $fc) || !mysqli_stmt_execute($stmt_fc)) {
                 echo 0; exit;
            }
        }
        mysqli_stmt_close($stmt_fc);
    }

    echo 1; 
    exit;
}



// TOGGLE STATUS
if (isset($_POST['toggle_status'])) {

    $frm_data = filteration($_POST);

    $q = "UPDATE `rooms` SET `status`=? WHERE `id`=?";
    $v = [$frm_data['value'], $frm_data['toggle_status']];

    echo update($q, $v, 'ii') ? 1 : 0;
}



//add image
if(isset($_POST['add_image']))
{
    $frm_data = filteration($_POST);

    // Assuming 'image' is the name of your file input
    $img_r = uploadImage($_FILES['image'], ROOMS_FOLDER); 

    if($img_r == 'inv_img'){
        echo 'inv_img'; 
    }
    else if($img_r == 'inv_size'){
        echo 'inv_size';
    }
    else if($img_r == 'upd_failed'){
        echo 'upd_failed'; 
    }
    else{
        // CRITICAL FIX 1: Verify Table Name ('rooms_images' assumed)
        $q = "INSERT INTO `rooms_images`(`room_id`, `image`) VALUES (?,?)";
        
        // CRITICAL FIX 2: Ensure room_id is valid (comes from hidden input)
        $room_id_int = (int)$frm_data['room_id']; 
        $values = [$room_id_int, $img_r]; 
        
        // 'is' => i for room_id (integer), s for image filename (string)
        $res = insert($q, $values, 'is'); 
        
        // Return 1 for success, 0 for database failure
        if($res > 0) {
            echo 1; 
        } else {
            echo 0; 
        }
    }
}



// 2. GET ROOM IMAGES BLOCK (DISPLAY LOGIC)
if(isset($_POST['get_room_images']))
{
    $frm_data = filteration($_POST);

    $res = select(
        "SELECT * FROM `rooms_images` WHERE `room_id`=?",
        // 'get_room_images' field mein room_id bheja ja raha hai
        [$frm_data['get_room_images']], 
        'i'
    );

    //CRITICAL CHECK: ROOMS_IMG_PATH should be the full web URL path
    $path = ROOMS_IMG_PATH; 
    $output = "";

    while($row = mysqli_fetch_assoc($res))
    {
        if($row['thumb']==1){
            $thumb_btn = "<i class='bi bi-check-lg text-light bg-success px-2 py-1 rounded fs-5'></i>";
        }
        else{
            $thumb_btn = "<button onclick='thumb_image($row[sr_no],$row[room_id])' class='btn btn-secondary shadow-none'>
                                 <i class='bi bi-check-lg'></i>
                            </button>";
        }

        $output .= <<<data
            <tr class='align-middle'>
                <td><img src="{$path}{$row['image']}" class="img-fluid"></td>
                <td>$thumb_btn</td>
                <td>
                    <button onclick='rem_image($row[sr_no],$row[room_id])' class='btn btn-danger shadow-none'>
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        data;
    }
    echo $output;
}



//remove image
  if(isset($_POST['rem_image']))
{
    $frm_data = filteration($_POST);
    $values = [$frm_data['image_id'],$frm_data['room_id']];

    // SELECT correct query
    $pre_q = "SELECT * FROM `rooms_images` WHERE `sr_no`=? AND `room_id`=?";
    $res = select($pre_q, $values, 'ii');

    $img = mysqli_fetch_assoc($res);

    if(deleteImage($img['image'], ROOMS_FOLDER)){
        
        $q = "DELETE FROM `rooms_images` WHERE `sr_no`=? AND `room_id`=?";
        $res = delete($q, $values, 'ii');

        echo $res;  // 1 = success

    } else {
        echo 0;
    }
}


// thumbnail
  if(isset($_POST['thumb_image']))
{
    $frm_data = filteration($_POST);
    
    $pre_q = "UPDATE `rooms_images` SET `thumb`=? WHERE `room_id`=?";
    $pre_v = [0,$frm_data['room_id']];
    $pre_res = update($pre_q,$pre_v,'ii');

    $q = "UPDATE `rooms_images` SET `thumb`=? WHERE `sr_no`=? AND `room_id`=?";
    $v = [1,$frm_data['image_id'],$frm_data['room_id']];
    $res = update($q,$v,'iii');

    echo $res;

}




  if(isset($_POST['remove_room']))
  {
    $frm_data = filteration($_POST);

    $res1 = select("SELECT * FROM `rooms_images` WHERE `room_id`=?",[$frm_data['room_id']],'i');

    while($row = mysqli_fetch_assoc($res1)){
        deleteImage($row['image'],ROOMS_FOLDER);
    }


    $res2 = delete("DELETE FROM `rooms_images` WHERE `room_id`=?",[$frm_data['room_id']],'i');
    $res3 = delete("DELETE FROM `rooms_features` WHERE `room_id`=?",[$frm_data['room_id']],'i');
    $res4 = delete("DELETE FROM `rooms_facilities` WHERE `room_id`=?",[$frm_data['room_id']],'i');
    $res5 = update("UPDATE `rooms` SET `removed`=? WHERE `id`=?", [1, $frm_data['room_id']], 'ii');


    if($res2 || $res3 || $res4 ||$res5){
        echo 1;
    }
    else{
        echo 0;
    }
  }


?>
