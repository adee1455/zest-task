<?php
include '../config/db.php';

$query = "SELECT entries.*, staff.name AS staff_name, office_boys.name AS assigned_name FROM entries
          LEFT JOIN staff ON entries.staff_id = staff.id
          LEFT JOIN office_boys ON entries.assigned_to = office_boys.id
          WHERE DATE(entries.created_at) = CURDATE()
          ORDER BY entries.created_at DESC ";

$result = mysqli_query($conn, $query);

$boys_query = "SELECT * FROM office_boys";
$boys_result = mysqli_query($conn, $boys_query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
     <link rel="preconnect" href="https://fonts.googleapis.com">
     <link rel="shortcut icon" href="../assets/zest_logo.png" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">
    <title>Reception Dashboard</title>
    <link rel="stylesheet" href="reception.css">

</head>
<body>
    <div class="page-wrapper">
        <div class="container">
            <div class="logo">
                <a href="/zest-tour/staff-entry/index.php">
                    <img src="../assets/zest_logo.png" alt="">
                </a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Staff Name</th>
                        <th>Client Name</th>
                        <th>Location</th>
                        <th>Work</th>
                        <th>Assigned</th>
                        <th>Out Time</th>
                        <th>In Time</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td>
                            <?php echo $row['staff_name']; ?>
                        </td>
                        <td>
                            <?php echo $row['client_name']; ?>
                        </td>
                        <td>
                            <?php echo $row['location']; ?>
                        </td>
                        <td>
                            <?php echo $row['work_type']; ?>
                        </td>
                        <td>
                            <span class="status-badge <?php echo $row['status']; ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </td>
                        <td>
                            <?php 
                                if ($row['out_time']) {
                                    echo date("h:i A", strtotime($row['out_time']));
                                } else {
                                    echo "-";
                                }
                            ?>
                        </td>
                        <td>
                            <?php 
                                if ($row['in_time']) {
                                    echo date("h:i A", strtotime($row['in_time']));
                                } else {
                                    echo "-";
                                }
                            ?>
                        </td>
                         <td>

                            <?php if($row['status'] == 'pending') { ?>

                                <button type="button" class="action-btn confirm-btn openModalBtn" data-id="<?php echo $row['id']; ?>">
                                    Confirm
                                </button>

                            <?php } ?>

                            <?php if($row['status'] == 'assigned') { ?>

                            <a href="update-status.php?id=<?php echo $row['id']; ?>&type=out">

                                <button class="action-btn dark-btn">
                                    Mark Out
                                </button>
                            </a>

                        <?php } ?>

                        <?php if($row['status'] == 'out') { ?>

                            <a href="update-status.php?id=<?php echo $row['id']; ?>&type=in">
                                <button class="action-btn dark-btn">
                                    Mark In
                                </button>
                            </a>

                        <?php } ?>

                        <?php if($row['status'] == 'completed') { ?>

                            <span class="done-text">
                                Completed
                            </span>

                        <?php } ?>

                    </td>
                    <?php if(mysqli_num_rows($result) == 0) { ?>

                    <tr>
                        <td colspan="8">
                            No entries for today
                        </td>
                    </tr>

                    <?php } ?>
                </tr>

                 <?php } ?>

                </tbody>
            </table>
        </div>
    </div>

    <div class="modal-overlay" id="modalOverlay">
        <div class="modal">
            <h3>Office / Visa boy:</h3>
            <form action="assign.php" method="POST">
                <input type="hidden" name="entry_id" id="entry_id">
                <select name="assigned_to" required>
                    <option value="">
                        Select Boy
                    </option>
                    <?php while($boy = mysqli_fetch_assoc($boys_result)) { ?>
                    <option value="<?php echo $boy['id']; ?>">
                        <?php echo $boy['name']; ?>
                    </option>
                    <?php } ?>
                </select>

                <button class="submit-btn" type="submit">
                    Submit
                </button>
            </form>
        </div>
    </div>
    <script src="reception.js"></script>
</body>
</html>