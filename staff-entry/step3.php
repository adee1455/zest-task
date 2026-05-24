<?php
session_start(); 

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $_SESSION['client_name'] = $_POST['client_name'];
    $_SESSION['location'] = $_POST['location'];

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
    
    <title>Step 3</title>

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
    .logo{
            text-align: center;
        }
        .logo img{
           
            height: 180px;
        }
   
     .zest{
       padding-bottom: 20px;
        font-size: 38px;
        font-weight: 700;
        text-align: center;
    }
       form{
        width: 70%;
        margin: 0 auto;
    }
    select, button {
        width: 100%;
        padding: 12px;
        margin-top: 15px;
    }
    button {
            background: red;
            color: white;
            border: none;
            border-radius: 25px;
            width: 25%;
            cursor: pointer;
        }
    select{
        border-radius: 12px;
        border-bottom: 1px solid red;
        border-top: none;
        border-left: none;
        border-right: none;
        padding: 16px;
        font-size: 16px;
        background: white;
        outline: none;
    }
     .payment-options {
            display: none;
            margin-top: 20px;
        }

    .radio-group {
    display: grid;
    grid-template-columns: 1fr 1fr;
    row-gap: 24px;
    column-gap: 60px;
    margin-top: 25px;
    padding-left: 10px;

        }

    .radio-group label {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 18px;
    cursor: pointer;
}

.radio-group input[type="radio"] {

    appearance: none;
    -webkit-appearance: none;

    width: 18px;
    height: 18px;

    border: 2px solid #222;
    border-radius: 50%;

    position: relative;
    cursor: pointer;
}

.radio-group input[type="radio"]:checked {

    border-color: #ff1a1a;
}

.radio-group input[type="radio"]:checked::before {

    content: "";

    width: 10px;
    height: 10px;

    background: #ff1a1a;

    border-radius: 50%;

    position: absolute;

    top: 50%;
    left: 50%;

    transform: translate(-50%, -50%);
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

        <form action="save.php" method="POST">

            <label style="margin-bottom:20px; font-size:20px; font-weight: 400;" for="">Work:</label>
            <br>
            <select name="work_type" id="work_type" required>

            <option value="">Select Work</option>

            <option value="Components">Components</option>

            <option value="Payment">Payment</option>

            <option value="Delivery">Delivery</option>

        </select>

        <div class="payment-options" id="paymentOptions">

            <div class="radio-group">
              <!-- <div class="gr1"> -->
                <label>
                    <input type="radio"
                           name="payment_mode"
                           value="Components">

                    Components
                </label>

                <label>
                    <input type="radio"
                           name="payment_mode"
                           value="Cheque">

                    Cheque
                </label>
              <!-- </div> -->
              <!-- <div class="gr2"> -->
                <label>
                    <input type="radio"
                           name="payment_mode"
                           value="Credit Card">

                    Credit Card
                </label>
                <label>
                    <input type="radio"
                           name="payment_mode"
                           value="Not Given">

                    Not Given
                </label>
             <!-- </div> -->
            </div>

        </div>


        <hr style="margin-top: 40px; margin-bottom: 30px; border: none; border-top: 1px solid #cfcfcf;">

        <div style="display: flex; justify-content: center; padding-top: 20px; padding-bottom: 40px; gap: 20px;">
            <button type="submit">Save Entry</button>
            <button style="background:white; color:red; border: 1px solid red; font-weight: bold;" type="reset">Clear</button>
        </div>

        </form>
    </div>
    <script>
        const workType = document.getElementById('work_type');
        const paymentOptions = document.getElementById('paymentOptions');

        workType.addEventListener("change", function(){
            if(this.value === "Payment"){
                paymentOptions.style.display = "block";
            } else {
                paymentOptions.style.display = "none";

                const radios = paymentOptions.querySelectorAll("input[type='radio']");
                radios.forEach(radio => radio.checked = false);
            }
        });
    </script>
</body>
</html>