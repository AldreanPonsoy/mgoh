<?php
	require 'database/db_conn.php';
    $progress = 'In progress';
	if(ISSET($_POST['search'])){
		$date1 = date("Y-m-d", strtotime($_POST['date1']));
		$date2 = date("Y-m-d", strtotime($_POST['date2']));
		$query=mysqli_query($conn, "SELECT * FROM ticketing where `status`='$progress' && date(`sdate`) BETWEEN '$date1' AND '$date2'") or die(mysqli_error());
		$count = mysqli_num_rows($query);
		if($count > 0){
			while($row = mysqli_fetch_assoc($query)){
 ?>
 	<tr scope="row">
                        <td class="text-center"><?php echo htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="text-center"><?php echo htmlspecialchars($row['username'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="text-center"><?php echo htmlspecialchars($row['issue'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="text-center"><?php echo htmlspecialchars($row['department'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="text-center">
                        <?php
                        $status = $row['status'];
                        $safe_status = htmlspecialchars($status, ENT_QUOTES, 'UTF-8');
                        if($status == "Pending"){
                            echo '<button class="btn btn-warning">'.$safe_status.'</button>';
                        }else if($status == "In progress"){
                            echo '<button class="btn btn-info">'.$safe_status.'</button>';
                        }else if($status == "Cancelled"){
                            echo '<button class="btn btn-danger">'.$safe_status.'</button>';
                        }else if($status == "Done"){
                            echo '<button class="btn btn-success">'.$safe_status.'</button>';
                        }
                        ?>
                        </td>
                        <td class="text-center"><?php echo htmlspecialchars($row['create_datetime'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="text-center"><?php echo htmlspecialchars($row['adminfix'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="text-center"><?php echo htmlspecialchars($row['sdate'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                    <a class="btn btn-primary text-light" href="admin-ticket.php?id=<?php echo (int)$row['id']?>">Open</a>
                    <a class="btn btn-danger" href="admin-delete.php?id=<?php echo (int)$row['id']?>" onclick="return confirm('Are you sure to delete?')">Delete</a> 
                      
                        </td>
                    
                        </tr>
<?php
			}
		}else{
			echo'
			<tr>
				<td colspan = "9"><center>Record Not Found</center></td>
			</tr>';
		}
	}else{
        $progress = 'In progress';
		$query=mysqli_query($conn, "SELECT * FROM ticketing where `status`='$progress'") or die(mysqli_error());
		while ($row = mysqli_fetch_assoc($query)){
?>
	<tr scope="row">
                        <td class="text-center"><?php echo htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="text-center"><?php echo htmlspecialchars($row['username'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="text-center"><?php echo htmlspecialchars($row['issue'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="text-center"><?php echo htmlspecialchars($row['department'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="text-center">
                        <?php
                        $status = $row['status'];
                        $safe_status = htmlspecialchars($status, ENT_QUOTES, 'UTF-8');
                        if($status == "Pending"){
                            echo '<button class="btn btn-warning">'.$safe_status.'</button>';
                        }else if($status == "In progress"){
                            echo '<button class="btn btn-info">'.$safe_status.'</button>';
                        }else if($status == "Cancelled"){
                            echo '<button class="btn btn-danger">'.$safe_status.'</button>';
                        }else if($status == "Done"){
                            echo '<button class="btn btn-success">'.$safe_status.'</button>';
                        }
                        ?>
                        </td>
                        <td class="text-center"><?php echo htmlspecialchars($row['create_datetime'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="text-center"><?php echo htmlspecialchars($row['adminfix'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="text-center"><?php echo htmlspecialchars($row['sdate'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                    <a class="btn btn-primary text-light" href="admin-ticket.php?id=<?php echo (int)$row['id']?>">Open</a>
                    <a class="btn btn-danger" href="admin-delete.php?id=<?php echo (int)$row['id']?>" onclick="return confirm('Are you sure to delete?')">Delete</a>                         
                        </td>
                    
                        </tr>
<?php
		}
	}
?>