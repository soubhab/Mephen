<?php
	session_start();
	
	require "DbConnection.php";
	
	$dbConnectionObj = new DbConnection();
	$connection = $dbConnectionObj->get_connection();
	
	$isDeleteFlag=$_SESSION['isDeleteFlag'];
	
	if($isDeleteFlag == "YES")
	{
		$idForDelete=$_GET['id'];
		$tableName=$_GET['table'];
		
		if($tableName=="subscription")
		{
			try
			{
				$updateSqlQuery = "UPDATE tbl_mephen_subscription SET is_delete_flag=? WHERE id=?";
				$stmt= $connection->prepare($updateSqlQuery);
				$stmt->execute(['YES', $idForDelete]);
				
				$rowCount = $stmt->rowCount();
				
				if($rowCount == 1)
				{
					//$url="displayData.php?isDeleteFlag=YES";
					$url="displayData.php";
					
					header('Location: '.$url);
					die();
				}
				else
				{
					echo "Some error occurred in the subscription!!!";
				}
			} catch(Exception $e) {
			  echo 'Message: ' .$e->getMessage();
			}
		}
		else if($tableName=="contact")
		{
			try
			{
				$updateSqlQuery = "UPDATE tbl_mephen_contact SET is_delete_flag=? WHERE id=?";
				$stmt= $connection->prepare($updateSqlQuery);
				$stmt->execute(['YES', $idForDelete]);
				
				$rowCount = $stmt->rowCount();
				
				if($rowCount == 1)
				{
					//$url="displayData.php?isDeleteFlag=YES";
					
					$url="displayData.php";
					
					header('Location: '.$url);
					die();
				}
				else
				{
					echo "Some error occurred in the subscription!!!";
				}
			} catch(Exception $e) {
			  echo 'Message: ' .$e->getMessage();
			}
		}
		else
		{
			echo "Wrong input.";
		}
	}
	else
	{
		echo "Server ERROR 404.";
	}
?>