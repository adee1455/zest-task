<?php

include '../config/db.php';

$id = $_GET['id'];

$type = $_GET['type'];

if($type == "out"){

    $current_time = date("H:i:s");

    $query = " UPDATE entries SET status = 'out', out_time = '$current_time' WHERE id = '$id' ";

}

elseif($type == "in"){

    $current_time = date("H:i:s");

    $query = "UPDATE entries SET status = 'completed', in_time = '$current_time' WHERE id = '$id' ";

}

else{

    die("Invalid status type");
}

$result = mysqli_query($conn, $query);

if(!$result){

    die("Query Failed: " . mysqli_error($conn));
}

header("Location: index.php");

exit();

?>