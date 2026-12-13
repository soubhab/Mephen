<?php
	session_start();
	
	/*if(($_SESSION['isDeleteFlag'] == null) || ($_SESSION['isDeleteFlag'] == ""))
	{
		echo "Server Error 404";
	}
	else
	{ */
		$_SESSION['isDeleteFlag'] = "";
		
		$url="admin.html";
					
		header('Location: '.$url);
		die();
	//}
?>