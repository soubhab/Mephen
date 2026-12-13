<html>
	<head>
		<title>Mephen Technologies</title>
		
		<script type="text/javascript" src="js/jquery-3.5.1.min.js"></script>
		<!--<script type="text/javascript" src="js/bootstrap.js"></script>
		<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>-->
		<script type="text/javascript" src="js/ui_assembly.js"></script>
		<script>
			function redirect() {
			  window.location.href = "./adminConsole.php";
			  return false;
			}
		</script>
	</head>
	<body>
		<section style="height: 39px;padding: 30px;background: #1C2833;">
			<label style="  background-color: #1C2833;color: white;font-size: 40px;">Mephen Technologies</label>
		</section>
		<section style="padding: 30px;">
		
<?php

	$file_dir    = "Uploads/*";

	$files = glob($file_dir);
	
	$counter=0;
?>
	<table>
		<tr>
			<th>Serial No</th>
			<th>File Name</th>
			<th>Action</th>
		</tr>
<?php
	
	foreach($files as $file) {
		$counter = $counter +1;
?>
		<tr>
			<td><?php echo $counter ?></td><td><?php echo substr($file, 8) ?></td><td><?php echo "<a href='./download.php?nama=./".$file."'>Downoad</a>" ?></td>
		</tr>
<?php
	}
?>
	</table>
	</section>
	<section style="padding: 30px;">
		<button onclick="redirect()">Go back</button>
	</section>
	</body>
</html>