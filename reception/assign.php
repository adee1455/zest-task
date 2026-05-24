<?php

include '../config/db.php';

$entry_id = $_POST['entry_id'];

$assigned_to = $_POST['assigned_to'];

$query = " UPDATE entries SET assigned_to = '$assigned_to', status = 'assigned' WHERE id = '$entry_id' ";

mysqli_query($conn, $query);

header("Location: index.php");