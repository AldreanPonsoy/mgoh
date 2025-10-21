<?php
	session_start();
    include "database/db_conn.php";
    if(!isset($_SESSION['username'])){
		header('location:login.php');
	}

// get id and handle update submit
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])){
    // sanitize inputs
    $adminfix = mysqli_real_escape_string($conn, $_POST['adminfix']);
    $feedback = mysqli_real_escape_string($conn, $_POST['feedback']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $updateParts = array();
    $updateParts[] = "`adminfix`='". $adminfix ."'";
    $updateParts[] = "`feedback`='". $feedback ."'";
    $updateParts[] = "`status`='". $status ."'";

    // handle uploaded image if provided
    if(isset($_FILES['ticketing']) && isset($_FILES['ticketing']['tmp_name']) && is_uploaded_file($_FILES['ticketing']['tmp_name'])){
        $file = $_FILES['ticketing'];
        if($file['error'] === UPLOAD_ERR_OK && $file['size'] > 0){
            $origName = basename($file['name']);
            $imageFileType = strtolower(pathinfo($origName,PATHINFO_EXTENSION));
            $allowed = array('jpg','jpeg','png','gif');
            if(in_array($imageFileType, $allowed)){
                $maxSize = 3 * 1024 * 1024; // 3MB
                if($file['size'] <= $maxSize){
                    $imgInfo = @getimagesize($file['tmp_name']);
                    if($imgInfo !== false){
                        if(!is_dir(__DIR__ . '/upload')) mkdir(__DIR__ . '/upload');
                        $safeBase = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', pathinfo($origName, PATHINFO_FILENAME));
                        $newName = time() . '_' . $id . '_' . $safeBase . '.' . $imageFileType;
                        $target = __DIR__ . '/upload/' . $newName;
                        if(move_uploaded_file($file['tmp_name'], $target)){
                            $updateParts[] = "`photo`='".mysqli_real_escape_string($conn, $newName)."'";
                        }
                    }
                }
            }
        }
    }

    if(!empty($updateParts)){
        $sql = "UPDATE `ticketing` SET " . implode(',', $updateParts) . " WHERE id=".intval($id);
        mysqli_query($conn, $sql);
    }

    // redirect back to avoid resubmission
    header('Location: admin-ticket-result.php?id=' . intval($id));
    exit;
}

// fetch ticket row for display
$row = null;
if($id > 0){
    $sql = "SELECT * FROM ticketing WHERE id = '".intval($id)."' LIMIT 1";
    $res = mysqli_query($conn, $sql);
    if($res) $row = mysqli_fetch_assoc($res);
}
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
     
    <div class="list">
        <div class="viewport" id="viewport">
                <!-- Sidebar -->
                <div  class="sidebar" id="sidebar">
                <header>
                    <a href="">HOME</a>
                    </header>
                    <ul class="nav">
                    <li>
                        <a class="btn btn-success" href="admin-data.php">My Tickets</a>
                        <a class="btn btn-success" onclick="history.go(-1);">Back </a>
                    </li>
                </div>
                 <!--TABLE -->      
 
                <!-- Content -->
        <div class="content" id="content"> 
            <h1>Ticket Report</h1>
                <form action="" method="post" autocomplete="off" enctype="multipart/form-data">
                    <div class="col mb-3">
                        <label class="form-lebel">UserName</label>
                    <input type="text" class="form-control" name="username" value="<?php echo isset($row['username']) ? htmlspecialchars($row['username'], ENT_QUOTES, 'UTF-8') : '' ?>" readonly>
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
                                <img src="upload/<?php echo htmlspecialchars($row['photo'], ENT_QUOTES, 'UTF-8') ?>" alt="ticket image" style="max-width:100%;height:auto;cursor:pointer;" data-bs-toggle="modal" data-bs-target="#photoModalResult">
                                <div class="mt-2 text-center"><button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#photoModalResult">View</button></div>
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
                        <!-- Modal for image view -->
                        <div class="modal fade" id="photoModalResult" tabindex="-1" aria-labelledby="photoModalResultLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="photoModalResultLabel">Technician Report Image</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <?php if(!empty($row['photo'])): ?>
                                                <img src="upload/<?php echo htmlspecialchars($row['photo'], ENT_QUOTES, 'UTF-8') ?>" class="img-fluid" alt="ticket image">
                                        <?php else: ?>
                                                <p>No image to display.</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
            </div>
            </div>
        </div>
    </div>
    <nav class="navbar fixed-bottom navbar-expand-sm navbar-dark bg-green">
     
    </nav>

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