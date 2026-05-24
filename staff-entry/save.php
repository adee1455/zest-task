<?php

session_start();

include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $staff_id = $_SESSION['staff_id'];

    $client_name = $_SESSION['client_name'];

    $location = $_SESSION['location'];

    $work_type = $_POST['work_type'];


    $payment_mode = NULL;

    if ($work_type == "Payment") {

        $payment_mode = $_POST['payment_mode'];


        if (empty($payment_mode)) {

            die("Please select payment mode");
        }
    }

    $query = "INSERT INTO entries (staff_id, client_name, location, work_type, payment_mode) VALUES
    ('$staff_id',
     '$client_name',
     '$location',
     '$work_type',
     '$payment_mode')";

    mysqli_query($conn, $query);

    session_destroy();

    echo "<h1>Entry Saved Successfully! Redirecting in 3 seconds...</h1>";
    echo '<script>setTimeout(function(){ window.location.href = "/zest-tour/reception/index.php"; }, 3000);</script>';
    exit;
}
?>