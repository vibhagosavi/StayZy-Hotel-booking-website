<?php 

require('include/essentials.php');
require('include/db_config.php');
adminLogin();

// MARK AS READ
if(isset($_GET['seen'])){
    $frm_data = filteration($_GET);

    if($frm_data['seen']=='all'){
        
       
        $q = "UPDATE `user_queries_contact_us` SET `seen`=1";

        if(mysqli_query($con,$q)){
            $_SESSION['alert'] = ['type'=>'success','msg'=>'Marked all as read!'];
        } else {
            $_SESSION['alert'] = ['type'=>'danger','msg'=>'Operation failed!'];
        }
        header('Location: user_queries.php');
        exit;

    }
    else{
        $q = "UPDATE `user_queries_contact_us` SET `seen`=? WHERE `sr_no`=?";
        $values = [1,$frm_data['seen']];

        if(update($q,$values,'ii')){
            $_SESSION['alert'] = ['type'=>'success','msg'=>'Marked as read!'];
        } else {
            $_SESSION['alert'] = ['type'=>'danger','msg'=>'Operation failed!'];
        }
        header('Location: user_queries.php');
        exit;
    }
}

// DELETE
if(isset($_GET['del'])){
    $frm_data = filteration($_GET);

    if($frm_data['del']=='all'){
        $q = "DELETE FROM `user_queries_contact_us`";

        if(mysqli_query($con,$q)){
            $_SESSION['alert'] = ['type'=>'success','msg'=>'All data deleted!'];
        } else {
            $_SESSION['alert'] = ['type'=>'danger','msg'=>'Operation failed!'];
        }
        header('Location: user_queries.php');
        exit;
    }
    else{
        $q = "DELETE FROM `user_queries_contact_us` WHERE `sr_no`=?";
        $values = [$frm_data['del']];

        if(delete($q,$values,'i')){
            $_SESSION['alert'] = ['type'=>'success','msg'=>'Entry deleted!'];
        } else {
            $_SESSION['alert'] = ['type'=>'danger','msg'=>'Operation failed!'];
        }
        header('Location: user_queries.php');
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - User Queries</title>
    <?php require('include/links.php')?>
</head>

<body class="bg-light">

<?php require('include/header.php')?>


<div class="container-fluid" id="main-content">
    <div class="row">
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <h3 class="mb-4">USER QUERIES</h3>

            <!-- ALERT SHOW SECTION -->
            <?php 
            if(isset($_SESSION['alert'])){
                $type = $_SESSION['alert']['type'];
                $msg = $_SESSION['alert']['msg'];
                echo "
                <div class='alert alert-$type alert-dismissible fade show custom-alert' role='alert'>
                    $msg
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
                unset($_SESSION['alert']);
            }
            ?>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">

                    <div class="text-end mb-4">
                        <a href="?seen=all" class="btn btn-dark shadow-none btn-sm">
                            <i class="bi bi-check-all"></i> Mark all read
                        </a>
                        <a href="?del=all" class="btn btn-danger shadow-none btn-sm">
                            <i class="bi bi-trash"></i> Delete all
                        </a>
                    </div>

                    <div class="table-responsive-md" style="height:450px; overflow-y: scroll;">
                        <table class="table table-hover border">
                            <thead class="sticky-top">
                                <tr class="bg-dark text-white">
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th width="20%">Subject</th>
                                    <th width="20%">Message</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $q = "SELECT * FROM `user_queries_contact_us` ORDER BY `sr_no` DESC";
                                    $data = mysqli_query($con,$q);
                                    $i=1;

                                    while($row = mysqli_fetch_assoc($data)){
                                        $seen = '';

                                        if($row['seen'] != 1){
                                            $seen = '<a href="?seen='.$row['sr_no'].'" class="btn btn-sm rounded-pill btn-primary mx-1">Mark as Read</a><br>';
                                        }

                                        $seen .= '<a href="?del='.$row['sr_no'].'" class="btn btn-sm rounded-pill btn-danger mx-1 mt-2">Delete</a>';

                                        echo<<<query
                                        <tr>
                                            <td>$i</td>
                                            <td>$row[name]</td>
                                            <td>$row[email]</td>
                                            <td>$row[subject]</td>
                                            <td>$row[message]</td>
                                            <td>$row[date]</td>
                                            <td>$seen</td>
                                        </tr>
                                        query;
                                        $i++;
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<?php require('include/scripts.php')?> 



<script>
    setTimeout(function(){
        let alertBox = document.querySelector(".alert");
        if(alertBox){
            alertBox.classList.remove("show");
            alertBox.classList.add("fade");
        }
    }, 2500); // 2.5 seconds
</script>

</body>
</html>
