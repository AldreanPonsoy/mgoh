<!DOCTYPE html>
<?php
	session_start();
	if(!ISSET($_SESSION['id'])){
		header('location:login.php');
	}
?>
<?php

include "database/db_conn.php";
$id = $_GET['id'];
if(isset($_POST["submit"])) {
    // sanitize inputs
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $sdate = mysqli_real_escape_string($conn, $_POST['sdate']);
    $issue = mysqli_real_escape_string($conn, $_POST['issue']);
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $adminfix = mysqli_real_escape_string($conn, $_POST['adminfix']);
    $feedback = mysqli_real_escape_string($conn, $_POST['feedback']);

    $updateParts = array();
    $updateParts[] = "`username`='".$username."'";
    $updateParts[] = "`sdate`='".$sdate."'";
    $updateParts[] = "`issue`='".$issue."'";
    $updateParts[] = "`comment`='".$comment."'";
    $updateParts[] = "`status`='".$status."'";
    $updateParts[] = "`adminfix`='".$adminfix."'";
    $updateParts[] = "`feedback`='".$feedback."'";

    // Handle uploaded image (if any)
    if(isset($_FILES['ticketing']) && isset($_FILES['ticketing']['tmp_name']) && is_uploaded_file($_FILES['ticketing']['tmp_name'])){
        $file = $_FILES['ticketing'];
        if($file['error'] === UPLOAD_ERR_OK && $file['size'] > 0){
            $origName = basename($file['name']);
            $imageFileType = strtolower(pathinfo($origName,PATHINFO_EXTENSION));
            $allowed = array('jpg','jpeg','png','gif');
            if(in_array($imageFileType, $allowed)){
                $safeBase = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', pathinfo($origName, PATHINFO_FILENAME));
                $newName = time() . '_' . $id . '_' . $safeBase . '.' . $imageFileType;
                $target = __DIR__ . '/upload/' . $newName;
                if(move_uploaded_file($file['tmp_name'], $target)){
                    $updateParts[] = "`photo`='".mysqli_real_escape_string($conn, $newName)."'";
                }
            }
        }
    }

    $sql = "UPDATE `ticketing` SET " . implode(',', $updateParts) . " WHERE `id`='$id'";

    $result = mysqli_query($conn, $sql);


    if($result) {

        header("location:admin-update.php?msg=Data update successfully");
    }
    else{
        echo "failed " . mysql_error($conn);
    }
}

?>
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
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
            <!-- Modal for image view (edit) -->
            <div class="modal fade" id="photoModalEdit" tabindex="-1" aria-labelledby="photoModalEditLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="photoModalEditLabel">Technician Report Image</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-center">
                            <?php
                                    $id = $_GET['id'];
                                    $sql = "SELECT * FROM `ticketing` WHERE `id` = '$id' LIMIT 1";
                                    $result = mysqli_query($conn, $sql);
                                    while ($data = mysqli_fetch_assoc($result)) {
                                            if(!empty($data['photo'])){
                                                    echo '<img src="./upload/'.htmlspecialchars($data['photo'], ENT_QUOTES, 'UTF-8').'" class="img-fluid">';
                                            } else {
                                                    echo '<p>No image to display.</p>';
                                            }
                                    }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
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
        <div id="content"> 
            <div class="detail bg-smokewhite">
                <form action="" method="post" enctype="multipart/form-data"><br>
            <?php 
            $id = $_GET['id'];
            $sql = "SELECT * FROM ticketing WHERE id = '$id' LIMIT 1";
            $result = mysqli_query($conn, $sql);
            $row = mysqli_fetch_assoc($result);
            ?>
            <h1>Ticket Report</h1>
            <!-- single form above handles both data and file upload -->

            <div class="col mb-3">
                <div class="col">
                    <label class="form-lebel">UserName</label>
                    <input type="text" class="form-control" name="username"
                   value="<?php  echo $row['username']?>">
                </div>
            </div>

            <div class="col">
                    <label class="form-lebel">Request Date</label>
                    <input type="date" class="form-control" name="sdate"
                    value="<?php  echo $row['sdate']?>">
            </div><br>

        
            <div class="form-group mb-3">
                <label>Support Type:</label>
                    <select name="issue">
                        <option value="Software" <?php  echo ($row['issue']=='internet')? "checked":"";?>>SOFTWARE</option>
                        <option value="Internet" <?php  echo ($row['issue']=='hardware')? "checked":"";?>>INTERNET</option>
                        <option value="Hardware" <?php  echo ($row['issue']=='software')? "checked":"";?>>HARDWARE</option>
                    </select>
            </div>  

            <div class="form-comment mb-3">
                <label class="form-comments" >Problem Description :</label><br>
                <textarea type="text" class="form-control" id="4" cols="55" rows="4" name="comment"><?php  echo $row['comment']?></textarea>
            </div>
            
            <div class="form-group mb-3">
                <label>Select Status:</label>
                    <select name="status">
                    <option value="Done" <?php  echo ($row['issue']=='In Progress')? "checked":"";?>>Done</option>
                        <option value="Cancelled" <?php  echo ($row['issue']=='Pending')? "checked":"";?>>Cancelled</option>
                    </select>
            </div>  


            <p class="text-muted">(It Fix The Ticket)</p>
            <div class="col">
                    <label class="form-name"> Tech Name</label>
                    <input type="text" class="form-control" name="adminfix"
                    value="<?php  echo $row['adminfix']?>">
                </div>
                <div class="form-comment mb-3">
                <label class="form-comments" >Feedback:</label><br>
                <textarea type="text" class="form-control" id="4" cols="55" rows="4" name="feedback"><?php  echo $row['feedback']?></textarea>
            </div>
            <div class="form-btn content">
                <button type="submit" class="btn btn-success" name="submit">Submit</button>
                <a class="btn btn-danger" onclick="history.go(-1);">Back</a>
            </div>
                <br>
            </div>
            <!-- end main form -->
            </form>
                    </div>
                </div>

            <div class="report bg-white">
        <div>
            <h2>Technician Report Image</h2>
            <div class="form-group"><br>
                <label for="ticketing">Upload The Image</label>
                <input class="form-control" type="file" name="ticketing" id="file">
            </div>

            <div id="display-image">
            <?php
                $id = $_GET['id'];
                $sql = "SELECT * FROM `ticketing` WHERE `id` = '$id' LIMIT 1";
                $result = mysqli_query($conn, $sql);
                while ($data = mysqli_fetch_assoc($result)) {
            ?>
                <?php if(!empty($data['photo'])): ?>
                    <img src="./upload/<?php echo htmlspecialchars($data['photo'], ENT_QUOTES, 'UTF-8') ?>" style="max-width:100%;height:auto;cursor:pointer;" alt="ticket image" data-bs-toggle="modal" data-bs-target="#photoModalEdit">
                    <div class="mt-2 text-center"><button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#photoModalEdit">View</button></div>
                <?php else: ?>
                    <p>No image uploaded.</p>
                <?php endif; ?>
            <?php
                }
            ?>
            </div><br>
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
    <script type="text/javascript">
        $(document).ready(function(){
            $("#statusval").on("change",function(){
                var value = $(this).val();
            //alert(value);
            $.ajax({
                    url:"filter/fetch.php",
                    type:"POST",
                    data:"request=" + value,
                    beforeSend:function(){
                        $(".container-fluid").html("<span>working...</span>");
                    },
                    success:function(data){
                        $(".container-fluid").html(data);
                    }
                
                });
            });
        });

    </script>
    <script type="text/javascript">
                $(document).ready(function(){
                    $("#issue").on("change",function(){
                        var value = $(this).val();
                    //alert(value);
                    $.ajax({
                            url:"filter/issue.php",
                            type:"POST",
                            data:"request=" + value,
                            beforeSend:function(){
                                $(".container-fluid").html("<span>working...</span>");
                            },
                            success:function(data){
                                $(".container-fluid").html(data);
                            }
                        
                        });
                    });
                });
            </script>
                <script>
                    $(document).ready(function(){
                        $("#myInput").on("keyup",function(){
                            var value = $(this).val().toLowerCase();
                            $("#myTable tr").filter(function(){
                                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                            });
                        });
                    });
                </script>
            <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
            <script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
            <script src="js/delete.js"></script>
            <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
            <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.2/moment.min.js"></script>
            <script src="https://cdn.datatables.net/datetime/1.4.1/js/dataTables.dateTime.min.js"></script>
            <script src="js/filterdate.js"></script>


</body>
</html>