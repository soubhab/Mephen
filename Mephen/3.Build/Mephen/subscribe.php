<?php
		require "DbConnection.php";
		
		try {
		    $dbConnectionObj = new DbConnection();
		    $connection = $dbConnectionObj->get_connection();
			
			$currentDateTime = date('Y-m-d H:i:s');
			$emailVal=$_POST['txtEmail'];
			
			$sql = "select * from tbl_mephen_subscription where email_id='$emailVal';"; 
			
			$result = $connection->query($sql);
			
			$result_rows = $result->fetchColumn(); 

			if ($result_rows > 0) 
			{
				echo "<strong>The email ".$emailVal." is already registered!!!</strong>";
			}
			else
			{
				$registration_Insert_Statement = $connection->prepare("INSERT INTO tbl_mephen_subscription (email_id, entry_datetime, is_delete_flag) VALUES ('$emailVal', '$currentDateTime', 'NO')");
					
				if ($registration_Insert_Statement->execute()) {
				 echo "<strong>The email ".$emailVal." has been succesfully registered!!!</strong>";
				} else {
				   echo "<strong>There is some problem with system. Try again later.</strong>";
				}
			}
		} catch (Exception $error2) {
			echo "<strong>Some system error occurred.</strong>";
		}
?>

<br />
<br />
<button onclick="history.back()">Go Back</button>