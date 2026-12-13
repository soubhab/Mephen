<?php
	session_start();

	require "DbConnection.php";
	
	$dbConnectionObj = new DbConnection();
	$connection = $dbConnectionObj->get_connection();
	
	$isDeleteFlag=$_SESSION['isDeleteFlag'];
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
	</script>
	<section>
		<div style="float: right;margin-right: 10%;"><a href="./logout.php">Logout</a></dev>
	</section>
		<section>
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
						<th>ACTION</th>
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
							<td><a href="" onclick="return subscriptionDeleteFunction(<?php echo $row["id"] ?>)">Delete</a></td>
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
		
		<section>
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
						<th>ACTION</th>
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
							<td><a href="" onclick="return contactDeleteFunction(<?php echo $row["id"] ?>)">Delete</a></td>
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
	</body>
</html>