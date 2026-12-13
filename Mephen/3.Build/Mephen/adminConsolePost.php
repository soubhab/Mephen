<?php
		session_start();
	
		require "DbConnection.php";
		
		try 
		{
		    $dbConnectionObj = new DbConnection();
		    $connection = $dbConnectionObj->get_connection();
			
			$txtUserName = $_SESSION["username"];
			
			$slsData=$_POST['datas'];
			$_SESSION["isDeleteFlag"] = $slsData;
			
			$url="displayData.php";
						
			header('Location: '.$url);
			die();
			
		} catch (Exception $error2) {
			echo "<strong>Some system error occurred.</strong>";
		}
?>