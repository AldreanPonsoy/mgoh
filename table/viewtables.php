<?php
	require 'database/db_conn.php';
	if(ISSET($_POST['search'])){
		$date1 = date("Y-m-d", strtotime($_POST['date1']));
		$date2 = date("Y-m-d", strtotime($_POST['date2']));
		$query=mysqli_query($conn, "SELECT * FROM ticketing WHERE date(`sdate`) BETWEEN '$date1' AND '$date2'") or die(mysqli_error());
		$row=mysqli_num_rows($query);
		if($row>0){
			while($row=mysqli_fetch_array($query)){
?>
	<tr>
        <td class="text-center"><?php echo $row['id'] ?></td>
        <td class="text-center"><?php echo $row['username'] ?></td>
    <td class="text-center"><?php echo $row['issue'] ?></td>
        <td class="text-center"><?php echo $row['department'] ?></td>
        <td class="text-center">  
        <?php 
        if($row['status'] == "Pending"){
            echo '<button class="btn btn-warning">'.$row['status'].'</button>';
        }else if($row['status'] == "In progress"){
            echo '<button class="btn btn-info">'.$row['status'].'</button>';
        }else if($row['status'] == "Cancelled"){
            echo '<button class="btn btn-danger">'.$row['status'].'</button>';
        }else if($row['status'] == "Done"){
            echo '<button class="btn btn-success">'.$row['status'].'</button>';
        }
        ?>
        </td>
        <td class="text-center"><?php echo $row['create_datetime'] ?></td>
        <td class="text-center"><?php echo $row['adminfix'] ?></td>
        <td class="text-center"><?php echo $row['sdate'] ?></td>
        </tr>
<?php
			}
		}else{
			echo'
			<tr>
				<td colspan = "4"><center>Record Not Found</center></td>
			</tr>';
		}
	}else{
		$query=mysqli_query($conn, "SELECT * FROM ticketing") or die(mysqli_error());
		while ($row = mysqli_fetch_assoc($query)){
?>
	<tr>
        <td class="text-center"><?php echo $row['id'] ?></td>
        <td class="text-center"><?php echo $row['username'] ?></td>
    <td class="text-center"><?php echo $row['issue'] ?></td>
    <td class="text-center"><?php echo $row['department'] ?></td>
        <td class="text-center">  
        <?php 
        if($row['status'] == "Pending"){
            echo '<button class="btn btn-warning">'.$row['status'].'</button>';
        }else if($row['status'] == "In progress"){
            echo '<button class="btn btn-info">'.$row['status'].'</button>';
        }else if($row['status'] == "Cancelled"){
            echo '<button class="btn btn-danger">'.$row['status'].'</button>';
        }else if($row['status'] == "Done"){
            echo '<button class="btn btn-success">'.$row['status'].'</button>';
        }
        ?>
        </td>
        <td class="text-center"><?php echo $row['create_datetime'] ?></td>
        <td class="text-center"><?php echo $row['adminfix'] ?></td>
        <td class="text-center"><?php echo $row['sdate'] ?></td>
        </tr>
<?php
		}
	}
?>