<?php
	session_start();
	if(!ISSET($_SESSION['username'])){
		header('location:login.php');
	}
?>
<?php

include "database/db_conn.php";
$id = $_GET['id'];
if(isset($_POST["submit"])) {
    $adminfix = $_POST['adminfix'];
    $feedback = $_POST['feedback'];
    $status = $_POST['status'];

    $sql = "UPDATE `ticketing` SET `adminfix`='$adminfix',`feedback`='$feedback', `status`='$status'
    WHERE id=$id";

    $result = mysqli_query($conn, $sql);



    if($result) {

        header("location:admin-index.php?msg=Data update successfully");
    }
    else{
        echo "failed " . mysql_error($conn);
    }
}

// Handle image upload separately (save button)
if(isset($_POST['save'])){
    $filename = $_FILES['ticketing']['name'];
    $imageFileType = strtolower(pathinfo($filename,PATHINFO_EXTENSION));
    $extensions_arr = array("jpg","jpeg","png","gif");
    if( in_array($imageFileType,$extensions_arr) ){
        if(move_uploaded_file($_FILES["ticketing"]["tmp_name"],'upload/'.$filename)){
            $insert = "UPDATE `ticketing` SET `photo`='$filename' WHERE id=$id";
            mysqli_query($conn, $insert);
        }
    }
}

// Fetch fresh row for display
$sql = "SELECT * FROM ticketing WHERE id = '$id' LIMIT 1";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css/stylesheet.css"/>
    <link rel="stylesheet" href="css/div-report.css"/>
    

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" 
    crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" 
    integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" 
    crossorigin="anonymous" 
    referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto|Varela+Round">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.css" />

    <title>Maintanance Tab</title>
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
</head>
<body>
    <header class="header">
		<h1 class="logo">
            <a href="admin-index.php"><i class="fa fa-ticket brand-icon"></i> MGOH TICKETING SYSTEM</a>
        </h1>
                <ul class="main-nav" role="navigation" aria-label="Main navigation">
                    <li><a href="admin-index.php">Home</a></li>
                    <li><a href="admin-profile.php">Profile</a></li>
                    <li><a href="admin-accounts.php">Accounts</a></li>
                    <li><a href="admin-status.php">Tickets</a></li>
                    <li><a href="logout.php" class="btn fa fa-sign-out" aria-label="Logout"></a></li>
                </ul>
    
        

    </header> 
        <div class="content">
            <h2 class="title">Update Ticket</h2>
            <div class="detail bg-smokewhite">
                <form action="" method="post" autocomplete="off">
                    <div class="col mb-3">
                        <label class="form-lebel">UserName</label>
                        <input type="text" class="form-control" name="username" value="<?php echo htmlspecialchars($row['username'], ENT_QUOTES, 'UTF-8') ?>" readonly>
                    </div>

                    <div class="col mb-3">
                        <label class="form-lebel">Request Date</label>
                        <input type="date" class="form-control" name="sdate" value="<?php echo htmlspecialchars($row['sdate'], ENT_QUOTES, 'UTF-8') ?>" readonly>
                    </div>

                    <div class="col-group mb-3">
                        <label>Support Type:</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['issue'], ENT_QUOTES, 'UTF-8') ?>" readonly>
                    </div>

                    <div class="col-comment mb-3">
                        <label class="form-comments">Problem Description :</label>
                        <textarea class="form-control" cols="55" rows="4" name="comment" readonly><?php echo htmlspecialchars($row['comment'], ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>

                    <div class="col-group mb-3">
                        <label>Select Status:</label>
                        <select name="status" class="form-control">
                            <option value="Pending" <?php echo ($row['status']=='Pending')? 'selected':''; ?>>Pending</option>
                            <option value="In progress" <?php echo ($row['status']=='In progress')? 'selected':''; ?>>In progress</option>
                            <option value="Cancelled" <?php echo ($row['status']=='Cancelled')? 'selected':''; ?>>Cancelled</option>
                            <option value="Done" <?php echo ($row['status']=='Done')? 'selected':''; ?>>Done</option>
                        </select>
                    </div>
                    <p class="text-muted">(I.T Fix The Ticket)</p>
                    <div class="col mb-3">
                        <label class="form-name">Tech Name</label>
                        <input type="text" class="form-control" name="adminfix" value="<?php echo htmlspecialchars($row['adminfix'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>

                    <div class="col-comment mb-3">
                        <label class="form-comments">Feedback:</label>
                        <textarea class="form-control" cols="55" rows="4" name="feedback" placeholder="Enter your Solution"><?php echo htmlspecialchars($row['feedback'], ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>
                        <h2>Technician Report Image</h2>
                        <div id="display-image">
                            <?php if(!empty($row['photo'])): ?>
                                <img src="upload/<?php echo htmlspecialchars($row['photo'], ENT_QUOTES, 'UTF-8') ?>" alt="ticket image">
                            <?php else: ?>
                                <p>No image uploaded.</p>
                            <?php endif; ?>
                        </div>
                            <div class="form-group">
                                <label for="ticketing">Upload The Image</label>
                                <input type="file" class="form-control" name="ticketing" accept="image/*">
                            </div>
                     <div class="col-btn">
                        <button type="submit" class="btn btn-primary" name="submit">Update</button>
                        <a class="btn btn-danger" onclick="history.go(-1);">Back</a>
                    </div>
            </form>
            </div>
            </div>
        </div>
    </div>  

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" 
    integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" 
    crossorigin="anonymous">
    </script>
     <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    <script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
            <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
            <script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
            <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
            <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.2/moment.min.js"></script>
            <script src="https://cdn.datatables.net/datetime/1.4.1/js/dataTables.dateTime.min.js"></script>

</body>
</html>