<?php
		require "DbConnection.php";
		
		try {
		    $dbConnectionObj = new DbConnection();
		    $connection = $dbConnectionObj->get_connection();
			
			$currentDateTime = date('Y-m-d H:i:s');
			
			$emailVal=$_POST['txtEmail'];
			$txtName=$_POST['txtName'];
			$txtPhoneNo=$_POST['txtPhoneNo'];
			$txtAddress=$_POST['txtAddress'];
			$txtCountry=$_POST['txtCountry'];
			$txtMessage=$_POST['txtMessage'];
			
			$sql = "select * from tbl_mephen_contact where email_id='$emailVal';"; 
			
			$result = $connection->query($sql); 
			$result_rows = $result->fetchColumn(); 

			if ($result_rows > 0) 
			{
				echo "<strong>The email ".$emailVal." is already registered!!!</strong>";
			}
			else
			{
				$registration_Insert_Statement = $connection->prepare("INSERT INTO tbl_mephen_contact (email_id, full_name, phone_number, message, country, address, entry_datetime, is_delete_flag) VALUES ('$emailVal', '$txtName', '$txtPhoneNo', '$txtMessage', '$txtCountry', '$txtAddress', '$currentDateTime', 'NO')");
					
				if ($registration_Insert_Statement->execute()) {
				 echo "<strong>The contact has been succesfully registered!!!</strong>";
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