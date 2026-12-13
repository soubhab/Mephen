<html>
	<head>
		<title>Mephen Technologies</title>
		
		<script type="text/javascript" src="js/jquery-3.5.1.min.js"></script>
		<!--<script type="text/javascript" src="js/bootstrap.js"></script>
		<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>-->
		<script type="text/javascript" src="js/ui_assembly.js"></script>
		<script>
			function redirect() {
			  window.location = "./admin.html";
			}
		</script>
	</head>
	<body>
		<section style="height: 39px;padding: 30px;background: #1C2833;">
			<label style="  background-color: #1C2833;color: white;font-size: 40px;">Mephen Technologies</label>
		</section>
		<section style="padding: 30px;">
<?php
  
  if ($_SERVER['REQUEST_METHOD'] !== 'POST')
  {
      echo "Empty data, please select file";
      die;
  }

  if (!isset($_FILES["fileupload"]))
  {
      echo "Wrong data struct";
      die;
  }

  if ($_FILES["fileupload"]['error'] != 0)
  {
    echo "Uploaded data error";
    die;
  }
  $target_dir    = "Uploads/";
  $target_file   = $target_dir . basename($_FILES["fileupload"]["name"]);
  $allowUpload   = true;
  $imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
  //$maxfilesize   = 800000;
  $allowtypes    = array('jpg', 'JPG', 'png', 'PNG', 'jpeg', 'JPEG', 'gif', 'GIF', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'pdf', 'mp3', 'MP3', 'zip', 'ZIP', 'mp4', 'MP4', 'txt', 'TXT');

  if(isset($_POST["submit"])) {
      /*$check = getimagesize($_FILES["fileupload"]["tmp_name"]);
      if($check !== false)
      {
          //
      }
      else
      {
          echo "This's not image file.";
          $allowUpload = false;
      }*/
	  
	  $allowUpload   = true;
  }

  if (file_exists($target_file))
  {
      echo "File already exist, don't allow overwrite";
      $allowUpload = false;
  }
  /*if ($_FILES["fileupload"]["size"] > $maxfilesize)
  {
      echo "Please upload file less than $maxfilesize (bytes).";
      $allowUpload = false;
  }*/

  if (!in_array($imageFileType,$allowtypes ))
  {
      echo "Only allow file type: JPG, PNG, JPEG, GIF, docx, doc, xls, xlsx, ppt, pptx, pdf, mp4, mp3";
      $allowUpload = false;
  }

  if ($allowUpload)
  {
      if (move_uploaded_file($_FILES["fileupload"]["tmp_name"], $target_file))
      {
          echo "File ". basename( $_FILES["fileupload"]["name"]). " uploaded success.";

      }
      else
      {
          echo "Error when upload file.";
      }
  }
  else
  {
      echo "Error upload, may be large filesize, or wrong file type...";
  }
?>
			<br />
			<br />
			<button onclick="history.back()">Go Back</button>
		</section>
	</body>
</html>