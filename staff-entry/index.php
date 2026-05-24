<?php
session_start();

include '../config/db.php';

$query = "SELECT * FROM staff";
$result = mysqli_query($conn, $query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="shortcut icon" href="../assets/zest_logo.png" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">
    <title>Staff Entry</title>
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
            width: 35%;
            cursor: pointer;
        }
        .logo{
            text-align: center;
        }
        .logo img{
           
            height: 170px;
        }

        .zest{
        padding-bottom: 10px;
        font-size: 38px;
        font-weight: 700;
        text-align: center;
    }

     select{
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
             <a href="/zest-tour/reception/index.php">
                    <img src="../assets/zest_logo.png" alt="">
                </a>
        </div>

        <div class="heading">
            <h1 class="zest">Welcome to Zest Tours & Travels</h1>
        </div>

        <form action="step2.php" method="POST">
            <label>Staff Name:</label>
            <select name="staff_id" required>
                <option value="">Select Staff Name</option>
                <?php while($staff = mysqli_fetch_assoc($result)) { ?>
                    <option value="<?php echo $staff['id']; ?>">
                        <?php echo $staff['name']; ?>
                    </option>
                <?php } ?>
            </select>

            <hr style="margin-top: 40px; margin-bottom: 30px; border: none; border-top: 1px solid #cfcfcf;">

            <div style="display: flex; justify-content: center; padding-top: 20px; padding-bottom: 40px;">
                <button type="submit">Next</button>
            </div>

        </form>
    </div>
</body>
</html>