<?php
		session_start();
?>
<html>
	<head>
		<title>Mephen Technologies</title>
		
		<script type="text/javascript" src="js/jquery-3.5.1.min.js"></script>
		<!--<script type="text/javascript" src="js/bootstrap.js"></script>
		<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>-->
		<script type="text/javascript" src="js/ui_assembly.js"></script>
	</head>
	<body>
		<section style="height: 39px;padding: 30px;background: #1C2833;">
			<label style="  background-color: #1C2833;color: white;font-size: 40px;">Mephen Technologies</label>
			<div style="float: right;margin-right: 10%;"><label style="background-color: #1C2833;color: white;">Welcome <?php echo $_SESSION["username"] ?>,</label>&nbsp;&nbsp;&nbsp;&nbsp;<a style="color: white;" href="./logout.php">Logout</a></div>
		</section>
<?php
		$userName = $_SESSION["username"];
		
		if($userName == "admin")
		{
?>
		<section style="padding: 30px;margin: 30px;">
			<form action="./adminConsolePost.php" method="POST">
				<table style="border-spacing: 1em 1em">
					<tr>
						<td><label for="datas"><b>Display records: </b></label></td>
						<td>
						   <select name="datas" id="datas">
							<option value="YES">Display existing records.</option>
							<option value="NO">Display deleted records.</option>
						  </select>
						</td>
					</tr>
					<tr>
						<td>&nbsp;&nbsp;</td>
						<td>
							<!--<input type = "button" onclick = "cancelAdminForm()" value = "Cancel"> -->
							<button type="submit" value="Login">Submit</button>
						</td>
					</tr>
				</table>
			</form>
		</section>
<?php
		}
?>
		<section style="padding: 30px;margin-left:12%;">
			<?php
			if($userName == "moderator")
			{
?>
			<p><a href="./displayData.php">Display records</a></p>
<?php			
			}
?>
			<p><a href="./FileUploadMephen.html" target="_blank">Click Here to upload files</a></p>
			<p><a href="./FileDownloadMephen.php" target="_blank">Click Here to download files</a></p>
		</section>
	</body>
</html>