<?php
		session_start();
	
		require "DbConnection.php";
		
		try 
		{
		    $dbConnectionObj = new DbConnection();
		    $connection = $dbConnectionObj->get_connection();
			
			if($_POST['loginhddn'] != 'loginhddn')
			{
				echo "Server error 404.";
			}
			else
			{
				$txtUserName=$_POST['txtUserName'];
				$txtPassword=$_POST['txtPassword'];
				$slsData=$_POST['datas'];
				
				$_SESSION["isDeleteFlag"] = $slsData;
				
				if(empty($txtUserName) || empty($txtPassword))
				{
					echo "<strong>You did not fill out the required fields.<strong>";
?>
				<br />
				<br />
				<button onclick="history.back()">Go Back</button>
<?php
				}
				else
				{
					if(($txtUserName == "admin") && ($txtPassword == "admin"))
					{	
						$url="displayData.php";
						
						header('Location: '.$url);
						die();
					}
					else
					{
						echo "<strong>Username or Password is not correct.<strong>";
?>
				<br />
				<br />
				<button onclick="history.back()">Go Back</button>
<?php					
					}
				}
			}
				
		} catch (Exception $error2) {
			echo "<strong>Some system error occurred.</strong>";
		}
?>