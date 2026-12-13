<?php
	session_start();

	require "DbConnection.php";
	
	$dbConnectionObj = new DbConnection();
	$connection = $dbConnectionObj->get_connection();
	
	$isDeleteFlag=$_SESSION['isDeleteFlag'];
	
	$userName = $_SESSION["username"];
?>
<html>
	<head>
		<title>Mephen Technologies</title>
	</head>
	<body>
	<style>
	table, th, td {
	  border:1px solid black;
	}
	</style>
	<script>
	function subscriptionDeleteFunction(idVal) {
	  var text = "Do you really want to delete?";
	  if (confirm(text) == true) {
		window.location = "./deleteRecord.php?id="+idVal+"&table=subscription";
		return false;
	  } else {
		//Do Nothing.
	  }
	}
	
	function contactDeleteFunction(idVal) {
	  var text = "Do you really want to delete?";
	  if (confirm(text) == true) {
		window.location = "./deleteRecord.php?id="+idVal+"&table=contact";
		return false;
	  } else {
		//Do Nothing.
	  }
	}
	
	function redirect() {
	  window.location = "./adminConsole.php";
	}
	</script>
	<section style="height: 39px;padding: 30px;background: #1C2833;">
			<label style="  background-color: #1C2833;color: white;font-size: 40px;">Mephen Technologies</label>
			<div style="float: right;margin-right: 10%;"><label style="background-color: #1C2833;color: white;">Welcome <?php echo $_SESSION["username"] ?>,</label>&nbsp;&nbsp;&nbsp;&nbsp;<a style="color: white;" href="./logout.php">Logout</a></div>
	<section>
	<section style="padding: 30px;">
			<?php
				if ($isDeleteFlag == "YES")
				{
			?>
					<h1>Mephen Subscription and Contact management</h1>
					<h3>Displaying the table of new subscriptions</h3>
					<table>
					<tr>
						<th>SL NO</th>
						<th>TABLE ID</th>
						<th>EMAIL</th>
						<th>DATETIME</th>
			<?php
						if($userName == "admin")
						{
			?>
						<th>ACTION</th>
			<?php
						}
			?>
					</tr>
			<?php
					$sqlForNewSubs = "SELECT * FROM tbl_mephen_subscription WHERE is_delete_flag='NO' order by entry_datetime desc";
					$resultForNewSubs = $connection->query($sqlForNewSubs);

					if ($resultForNewSubs->rowCount() > 0) {
					  $counter=1;
					  while($row = $resultForNewSubs->fetch()) {
			?>
						<tr>
							<td><?php echo $counter ?></td>
							<td><?php echo $row["id"] ?></td>
							<td><?php echo $row["email_id"] ?></td>
							<td><?php echo $row["entry_datetime"] ?></td>
			<?php
						if($userName == "admin")
						{
			?>			
							<td><a href="" onclick="return subscriptionDeleteFunction(<?php echo $row["id"] ?>)">Delete</a></td>
			<?php
						}
			?>
						</tr>
			<?php
						$counter = $counter + 1;
					  }
					} else {
			?>
					  <tr style="border: 0px"><td style="border: 0px"><?php echo "0 results" ?></td></tr>
			<?php
					}
			?>
					</table>
			<?php
				}
				elseif ($isDeleteFlag == "NO")
				{
			?>
					<h3>Displaying the table of deleted subscriptions</h3>
					<table>
					<tr>
						<th>SL NO</th>
						<th>TABLE ID</th>
						<th>EMAIL</th>
						<th>DATETIME</th>
					</tr>
			<?php
					$sqlForNewSubsD = "SELECT * FROM tbl_mephen_subscription WHERE is_delete_flag='YES' order by entry_datetime desc";
					$resultForNewSubsD = $connection->query($sqlForNewSubsD);

					if ($resultForNewSubsD->rowCount() > 0) {
					  $counter=1;
					  while($row = $resultForNewSubsD->fetch()) {
			?>
						<tr>
							<td><?php echo $counter ?></td>
							<td><?php echo $row["id"] ?></td>
							<td><?php echo $row["email_id"] ?></td>
							<td><?php echo $row["entry_datetime"] ?></td>
						</tr>
			<?php
						$counter = $counter + 1;
					  }
					} else {
			?>
					  <tr style="border: 0px"><td style="border: 0px"><?php echo "0 results" ?></td></tr>
			<?php
					}
			?>
					</table>
			<?php
				}
				else
				{
			?>
					<h3>Wrong navigation page for subscription.</h3>
			<?php
				}
			?>
		</section>
		
		<br />
		<br />
		
		<section style="padding: 30px;">
			<?php
				if ($isDeleteFlag == "YES")
				{
			?>
					<h3>Displaying the table of new contacts</h3>
					<table>
					<tr>
						<th>SL NO</th>
						<th>TABLE ID</th>
						<th>FULL NAME</th>
						<th>PHONE NO</th>
						<th>EMAIL</th>
						<th>MESSAGE</th>
						<th>ADDRESS</th>
						<th>COUNTRY</th>
						<th>DATETIME</th>
			<?php
						if($userName == "admin")
						{
			?>
						<th>ACTION</th>
			<?php
						}
			?>
					</tr>
			<?php
					$sqlForNewContacts = "SELECT * FROM tbl_mephen_contact WHERE is_delete_flag='NO' order by entry_datetime desc";
					$resultForNewContacts = $connection->query($sqlForNewContacts);

					if ($resultForNewContacts->rowCount() > 0) {
					  $counter=1;
					  while($row = $resultForNewContacts->fetch()) {
			?>
						<tr>
							<td><?php echo $counter ?></td>
							<td><?php echo $row["id"] ?></td>
							<td><?php echo $row["full_name"] ?></td>
							<td><?php echo $row["phone_number"] ?></td>
							<td><?php echo $row["email_id"] ?></td>
							<td><?php echo $row["message"] ?></td>
							<td><?php echo $row["address"] ?></td>
							<td><?php echo $row["country"] ?></td>
							<td><?php echo $row["entry_datetime"] ?></td>
			<?php
						if($userName == "admin")
						{
			?>
							<td><a href="" onclick="return contactDeleteFunction(<?php echo $row["id"] ?>)">Delete</a></td>
			<?php
						}
			?>			
						</tr>
			<?php
						$counter = $counter + 1;
					  }
					} else {
			?>
					  <tr style="border: 0px"><td style="border: 0px"><?php echo "0 results" ?></td></tr>
			<?php
					}
			?>
					</table>
			<?php
				}
				elseif ($isDeleteFlag == "NO")
				{
			?>
					<h3>Displaying the table of deleted contacts</h3>
					<table>
					<tr>
						<th>SL NO</th>
						<th>TABLE ID</th>
						<th>FULL NAME</th>
						<th>PHONE NO</th>
						<th>EMAIL</th>
						<th>MESSAGE</th>
						<th>ADDRESS</th>
						<th>COUNTRY</th>
						<th>DATETIME</th>
					</tr>
			<?php
					$sqlForNewContacts = "SELECT * FROM tbl_mephen_contact WHERE is_delete_flag='YES' order by entry_datetime desc";
					$resultForNewContacts = $connection->query($sqlForNewContacts);

					if ($resultForNewContacts->rowCount() > 0) {
					  $counter=1;
					  while($row = $resultForNewContacts->fetch()) {
			?>
						<tr>
							<td><?php echo $counter ?></td>
							<td><?php echo $row["id"] ?></td>
							<td><?php echo $row["full_name"] ?></td>
							<td><?php echo $row["phone_number"] ?></td>
							<td><?php echo $row["email_id"] ?></td>
							<td><?php echo $row["message"] ?></td>
							<td><?php echo $row["address"] ?></td>
							<td><?php echo $row["country"] ?></td>
							<td><?php echo $row["entry_datetime"] ?></td>
						</tr>
			<?php
						$counter = $counter + 1;
					  }
				} else {
			?> 
					<tr style="border: 0px"><td style="border: 0px"><?php echo "0 results" ?></td></tr>
			<?php
					}
			?>
					</table>
			<?php
			    } else {
			?>
					<h3>Wrong navigation page for contacts.</h3>
			<?php
				}
			?>
		</section>
		<section style="padding: 30px;">
			<button onclick="redirect()">Go back</button>
		</section>
	</body>
</html>