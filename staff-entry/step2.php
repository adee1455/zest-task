<?php 
session_start();
if($_SERVER['REQUEST_METHOD']== 'POST'){
    $_SESSION['staff_id'] = $_POST['staff_id']; 
} else {
    header("Location: index.php");
    exit();

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
     <link rel="preconnect" href="https://fonts.googleapis.com">
     <link rel="shortcut icon" href="../assets/zest_logo.png" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">
    <title>Step 2</title>
<style>
    body{
          font-family: "Lato";
          background-color: #e5e5e5;
    }
    .container{
          width: 1100px;
            margin: 30px auto;
            background: #f8f4ed;
            padding: 40px;
            border-radius: 10px;
    }
    input, button {
        width: 100%;
        padding: 12px;
        margin-top: 15px;
    }
    .zest{
       padding-bottom: 20px;
        font-size: 38px;
        font-weight: 700;
        text-align: center;
    }
    button {
            background: red;
            color: white;
            border: none;
            border-radius: 25px;
            width: 25%;
            cursor: pointer;
        }
     .logo{
            text-align: center;
        }
        .logo img{
           
            height: 180px;
        }
    .input-group{
        display: flex;
        flex-direction: row;
        gap: 20px;
    }
    input{
        border-radius: 10px;
        border-bottom: 1px solid red;
        border-top: none;
        border-left: none;
        border-right: none;
        outline: none;
        padding: 16px;
        font-size: 16px;
        background: white;
    }
    .label-group{
        display: flex;
        flex-direction: row;
        gap: 375px;
    }
    form{
        width: 70%;
        margin: 0 auto;
    }
    form label{
        font-size: 18px;
        font-weight: 400;
    }
    .heading{
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 18px;

    margin: 30px 0 50px;
}

.heading::before,
.heading::after{

    content: "";

    width: 250px;
    height: 3px;
}
.heading::before{
    background: linear-gradient(
        to left,
        #fb2e2e,
        transparent
    );
}

.heading::after{
    background: linear-gradient(
        to right,
        #fb2e2e,
        transparent
    );
}
    
</style>    
</head>
<body>
    <div class="container">
        <div class="logo">
            <img src="../assets/zest_logo.png" alt="">
        </div>
        
        <div class="heading">
            <h1 class="zest">Welcome to Zest Tours & Travels</h1>
        </div>


        <form action="step3.php" method="POST">
            <div class="label-group">
            <label for="">Client Name:</label>
            <label for="">Location:</label>
            </div>
            <div class="input-group">
                <input type="text" name="client_name" placeholder="Enter Your Client Name" required>
                <input type="text" name="location" placeholder="Enter Your Location" required>
            </div>    

            <hr style="margin-top: 40px; margin-bottom: 30px; border: none; border-top: 1px solid #cfcfcf;">

            <div style="display: flex; justify-content: center; padding-top: 20px; padding-bottom: 40px;">
                <button type="submit">Next</button>
            </div>
        </form>
    </div>
</body>
</html>