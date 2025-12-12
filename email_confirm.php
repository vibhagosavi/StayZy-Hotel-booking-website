

<?php


require('admin/include/essentials.php');
require('admin/include/db_config.php');
date_default_timezone_set('Asia/Kolkata');

if(isset($_GET['email']) && isset($_GET['token']))
{
    $email = $_GET['email'];
    $token = $_GET['token'];

    // check user exists
    $u_exist = select(
        "SELECT * FROM user_cred WHERE email=? AND token=? LIMIT 1",
        [$email, $token],
        "ss"
    );

    if(mysqli_num_rows($u_exist) == 1)
    {
        $u_fetch = mysqli_fetch_assoc($u_exist);

        if($u_fetch['is_verified'] == 0)
        {
            $update = update(
                "UPDATE user_cred SET is_verified=?, token=? WHERE email=?",
                [1, null, $email],
                "iss"
            );

            if($update)
            {
                echo "<script>
                        alert('Email verified successfully!');
                        window.location.href = 'index.php';
                      </script>";
            }
            else
            {
                echo "<script>
                        alert('Verification failed!');
                        window.location.href = 'index.php';
                      </script>";
            }
        }
        else
        {
            echo "<script>
                    alert('Email already verified!');
                    window.location.href = 'index.php';
                  </script>";
        }
    }
    else
    {
        echo "<script>
                alert('Invalid or Expired link!');
                window.location.href = 'index.php';
              </script>";
    }
}
else
{
    echo "<script>
            alert('Invalid request!');
            window.location.href = 'index.php';
          </script>";
}



?>

