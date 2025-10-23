<?php

	if($_GET['module']=='index') { 
		include("appweb/Views/index.php");
	}
	else{
		echo "<script>window.location = '404';</script>";
	}

?>