<?php
	$servername = "localhost";
	$username = "root";
	$password = "";
	$dbname = "helpdesk";
	
	$conn = mysqli_connect($servername, $username, $password, $dbname);
	
	if (!$conn){
		die("connection failed ". mysqli_connect_error());
	}
	if(ISSET($_POST['save'])){
		$image_name = $_FILES['photo']['name'];
		$image_temp = $_FILES['photo']['tmp_name'];
		$exp = explode(".", $image_name);
		$end = strtolower(end($exp));
		$allowed_ext = array("gif", "jpg", "jpeg", "png");
		if(in_array($end, $allowed_ext)){
			$maxSize = 3 * 1024 * 1024; // 3 MB
			if($_FILES['photo']['size'] <= $maxSize){
				$imgInfo = @getimagesize($image_temp);
				if($imgInfo !== false){
					if(!is_dir(__DIR__ . '/../upload')) mkdir(__DIR__ . '/../upload');
					$safeBase = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', pathinfo($image_name, PATHINFO_FILENAME));
					$name = time() . '_' . $safeBase . '.' . $end;
					$path = __DIR__ . '/../upload/' . $name;
					if(move_uploaded_file($image_temp, $path)){
						// store only filename in DB
						mysqli_query($conn, "INSERT INTO `ticketing` (`photo`) VALUES ('".mysqli_real_escape_string($conn, $name)."')") or die(mysqli_error($conn));
						echo "<script>alert('Image saved')</script>";
						header("location: index.php");
					}
				}
			}
		} else {
			echo "<script>alert('Image only')</script>";
		}
	}
?>