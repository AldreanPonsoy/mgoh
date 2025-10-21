<?php
	require_once 'database/db_conn.php';
	if(ISSET($_POST['update'])){
		$id = $_POST['id'];
		if(!empty($_FILES['photo']['name'])){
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
							// remove old file if exists (old value stored may be filename or path)
							$sql = "SELECT * FROM ticketing WHERE id='".mysqli_real_escape_string($conn, $id)."'";
							$query = mysqli_query($conn, $sql);
							$row = mysqli_fetch_array($query);
							if($row){
								$old = $row['photo'];
								if(!empty($old)){
									$oldPath = (strpos($old, 'upload/') === false) ? (__DIR__ . '/../upload/' . $old) : (__DIR__ . '/../' . $old);
									if(file_exists($oldPath)) @unlink($oldPath);
								}
							}
							// store only filename
							mysqli_query($conn, "UPDATE ticketing SET photo='".mysqli_real_escape_string($conn, $name)."' WHERE id='".mysqli_real_escape_string($conn, $id)."'") or die(mysqli_error($conn));
							header("Location: index.php");
						}
					}
				}
			} else {
				echo "<script>alert('Image only')</script>";
			}
		} else {
			// nothing to update
			header("Location: index.php");
		}
	}
?>