<?php
ob_start(); // Avoids any accidental output before JSON

// --------------- AJAX HANDLER (TOP ONLY) -----------------
if(isset($_SERVER['HTTP_X_REQUESTED_WITH']) 
&& strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'){
    
    header('Content-Type: application/json');

    if(isset($_POST['name'], $_POST['email'], $_POST['subject'], $_POST['message'])){

        require_once('admin/include/db_config.php');
        require_once('admin/include/essentials.php');

        $frm_data = filteration($_POST);

        // DB Insert
        $q = "INSERT INTO `user_queries_contact_us`
              (`name`,`email`,`subject`,`message`) VALUES (?,?,?,?)";
        $values = [
            $frm_data['name'],
            $frm_data['email'],
            $frm_data['subject'],
            $frm_data['message']
        ];
        $db_res = insert($q, $values, 'ssss');

        // Temporarily assuming mail send success
        $email_success = true;

        if($db_res == 1){
            echo json_encode(['status'=>'success','message'=>'Mail sent successfully!']);
        } else {
            echo json_encode(['status'=>'error','message'=>'Server down! Could not save message.']);
        }
        exit();
    } 
    else {
        echo json_encode(['status'=>'error','message'=>'All fields are required!']);
        exit();
    }
}
// ----------- END AJAX PART (No output before exit) --------


// --------------- PAGE CONTENT LOADING ---------------------
require_once('include/links.php');
require_once('admin/include/db_config.php');
require_once('admin/include/essentials.php');

$contact_q = "SELECT * FROM `contact_details` WHERE `sr_no`=?";
$values = [1];
$contact_r = mysqli_fetch_assoc(select($contact_q,$values,'i'));

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $settings_r['site_title'] ?? 'StaZy Hotel'; ?> - CONTACT</title>

    <style>
        .pop:hover {
            border-top-color: var(--teal) !important;
            transform: scale(1.03);
            transition: all 0.3s;
        }
        .custom-alert {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
        }
    </style>
</head>

<body class="bg-light">

<?php require('include/header.php'); ?>

<div class="my-5 px-4">
    <h2 class="fw-bold h-font text-center">CONTACT US</h2>
    <div class="h-line"></div>
    <p class="text-center mt-3">
        We’d love to hear from you! If you have questions, feel free to reach out.
    </p>
</div>

<div class="container">
    <div class="row">
        <!-- Contact Info -->
        <div class="col-lg-6 col-md-6 mb-4 px-4">
            <div class="bg-white rounded shadow p-4">
                <iframe class="w-100 rounded mb-3" height="320px"
                    src="<?php echo $contact_r['iframe'] ?>" loading="lazy"></iframe>

                <h5>Address</h5>
                <a href="<?php echo $contact_r['gmap'] ?>" target="_blank" class="d-inline-block text-dark text-decoration-none mb-2">
                    <i class="bi bi-geo-alt-fill"></i> <?php echo $contact_r['address'] ?>
                </a>

                <h5 class="mt-3">Call us</h5>
                <a href="tel:+<?php echo $contact_r['pn1'] ?>" class="text-dark d-inline-block mb-2 text-decoration-none">
                    <i class="bi bi-telephone-fill"></i> +<?php echo $contact_r['pn1'] ?>
                </a>
                <?php if($contact_r['pn2']!=''){ ?>
                <br><a href="tel:+<?php echo $contact_r['pn2'] ?>" class="text-dark text-decoration-none">
                    <i class="bi bi-telephone-fill"></i> +<?php echo $contact_r['pn2'] ?></a>
                <?php } ?>

                <h5 class="mt-4">Email</h5>
                <a href="mailto:<?php echo $contact_r['email'] ?>" class="text-dark text-decoration-none mb-2 d-inline-block">
                    <i class="bi bi-envelope-fill"></i> <?php echo $contact_r['email'] ?>
                </a>

                <h5 class="mt-3">Follow us</h5>
                <?php if($contact_r['tw']!=''){ ?>
                <a href="<?php echo $contact_r['tw']; ?>" class="text-dark fs-5 me-2"><i class="bi bi-twitter"></i></a>
                <?php } ?>
                <a href="<?php echo $contact_r['fb']; ?>" class="text-dark fs-5 me-2"><i class="bi bi-facebook"></i></a>
                <a href="<?php echo $contact_r['insta']; ?>" class="text-dark fs-5"><i class="bi bi-instagram"></i></a>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="col-lg-6 col-md-6 px-4">
            <div class="bg-white rounded shadow p-4">
                <form id="contact_form">
                    <h5>Send a message</h5>

                    <div class="mt-4">
                        <label class="form-label fw-bold">Name</label>
                        <input name="name" required type="text" class="form-control shadow-none">
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-bold">Email</label>
                        <input name="email" required type="email" class="form-control shadow-none">
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-bold">Subject</label>
                        <input name="subject" required type="text" class="form-control shadow-none">
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-bold">Message</label>
                        <textarea name="message" required class="form-control shadow-none" rows="10" style="resize:none;"></textarea>
                    </div>

                    <button type="submit" class="btn text-white custom-bg mt-3">SEND</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require('include/footer.php'); ?>

<script>
// Alert function
function alert_js(type, message){
    let div = document.createElement('div');
    div.className = `alert alert-${type==='success'?'success':'danger'} alert-dismissible fade show custom-alert`;
    div.innerHTML = `<strong>${message}</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
    document.body.prepend(div);
    setTimeout(() => div.remove(), 5000);
}

// AJAX Submit
document.getElementById('contact_form').addEventListener('submit', function(e){
    e.preventDefault();
    let data = new FormData(this);
    let btn = this.querySelector('button[type="submit"]');
    btn.disabled = true;
    btn.textContent = "SENDING...";

    fetch('contact.php', {
        method: 'POST',
        body: data,
        headers: {'X-Requested-With':'XMLHttpRequest'}
    })
    .then(res => res.json())
    .then(result => {
        btn.disabled = false;
        btn.textContent = "SEND";
        alert_js(result.status, result.message);
        if(result.status === 'success') this.reset();
    })
    .catch(err => {
        btn.disabled = false;
        btn.textContent = "SEND";
        alert_js('error','Something went wrong!');
        console.error(err);
    });
});
</script>

</body>
</html>
