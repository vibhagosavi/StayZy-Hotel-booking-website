<?php
require('../include/essentials.php');
require('../include/db_config.php');
adminLogin();

if (isset($_POST['get_users'])) {
    $res = selectAll('user_cred');
    $i = 1;

    $data = '';
    while ($row = mysqli_fetch_assoc($res)) {

        // Prepare delete button
        $del_btn = "
        <button type='button' onclick='remove_user($row[id])' class='btn btn-danger shadow-none btn-sm'>
            <i class='bi bi-trash'></i>
        </button>";

        // Verified badge
        $verified = "<span class='badge bg-warning'><i class='bi bi-x-lg'></i></span>";
        if ($row['is_verified'] == 1) {
            $verified = "<span class='badge bg-success'><i class='bi bi-check-lg'></i></span>";
            $del_btn = '';
        }

        // Status button
        $status = "<button onclick='toggle_status($row[id],0)' class='btn btn-dark btn-sm shadow-none'>active</button>";
        if (!$row['status']) {
            $status = "<button onclick='toggle_status($row[id],1)' class='btn btn-danger btn-sm shadow-none'>inactive</button>";
        }

        // Date - use datentime (as confirmed)
        $date = '';
        if (!empty($row['datentime'])) {
            $date = date("d-m-Y", strtotime($row['datentime']));
        } else {
            $date = 'N/A';
        }

        // PROFILE IMAGE - use USERS_IMG_PATH constant and safe filename
        $profile_filename = (isset($row['profile']) && $row['profile'] != '' && $row['profile'] != 'inv_size' && $row['profile'] != 'inv_img') ? $row['profile'] : 'default.png';

        $img_src = USERS_IMG_PATH . $profile_filename;

        $data .= "
            <tr>
                <td>$i</td>
                <td>
                    <img src='{$img_src}' width='55px' onerror=\"this.onerror=null;this.src='".USERS_IMG_PATH."default.png';\">
                    <br>{$row['name']}
                </td>
                <td>{$row['email']}</td>
                <td>{$row['phonenum']}</td>
                <td>{$row['address']} {$row['pincode']}</td>
                <td>{$row['dob']}</td>
                <td>$verified</td>
                <td>$status</td>
                <td>$date</td>
                <td>$del_btn</td>
            </tr>
        ";
        $i++;
    }
    echo $data;
}

if (isset($_POST['toggle_status'])) {
    $frm_data = filteration($_POST);

    $q = "UPDATE `user_cred` SET `status`=? WHERE `id`=?";
    $values = [$frm_data['value'], $frm_data['toggle_status']];

    echo update($q, $values, 'ii') ? 1 : 0;
}

if (isset($_POST['remove_user'])) {
    $frm_data = filteration($_POST);

    $res = delete(
        "DELETE FROM `user_cred` WHERE `id`=? AND `is_verified`=?",
        [$frm_data['user_id'], 0],
        'ii'
    );

    echo $res ? 1 : 0;
}

if (isset($_POST['search_user'])) {
    $frm_data = filteration($_POST);

    $query = "SELECT * FROM `user_cred` WHERE `name` LIKE ?";
    $res = select($query, ["%{$frm_data['name']}%"], 's');

    $i = 1;
    $data = '';

    while ($row = mysqli_fetch_assoc($res)) {

        $del_btn = "
        <button type='button' onclick='remove_user($row[id])' class='btn btn-danger shadow-none btn-sm'>
            <i class='bi bi-trash'></i>
        </button>";

        $verified = "<span class='badge bg-warning'><i class='bi bi-x-lg'></i></span>";
        if ($row['is_verified'] == 1) {
            $verified = "<span class='badge bg-success'><i class='bi bi-check-lg'></i></span>";
            $del_btn = '';
        }

        $status = "<button onclick='toggle_status($row[id],0)' class='btn btn-dark btn-sm shadow-none'>active</button>";
        if (!$row['status']) {
            $status = "<button onclick='toggle_status($row[id],1)' class='btn btn-danger btn-sm shadow-none'>inactive</button>";
        }

        $date = '';
        if (!empty($row['datentime'])) {
            $date = date("d-m-Y", strtotime($row['datentime']));
        } else {
            $date = 'N/A';
        }

        $profile_filename = (isset($row['profile']) && $row['profile'] != '' && $row['profile'] != 'inv_size' && $row['profile'] != 'inv_img') ? $row['profile'] : 'default.png';
        $img_src = USERS_IMG_PATH . $profile_filename;

        $data .= "
            <tr>
                <td>$i</td>
                <td>
                    <img src='{$img_src}' width='55px' onerror=\"this.onerror=null;this.src='".USERS_IMG_PATH."default.png';\">
                    <br>{$row['name']}
                </td>
                <td>{$row['email']}</td>
                <td>{$row['phonenum']}</td>
                <td>{$row['address']} {$row['pincode']}</td>
                <td>{$row['dob']}</td>
                <td>$verified</td>
                <td>$status</td>
                <td>$date</td>
                <td>$del_btn</td>
            </tr>
        ";
        $i++;
    }

    echo $data;
}
?>
