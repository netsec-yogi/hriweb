<?php 
	//form validation
	if (isset($_POST))
	{
		//designation
		$designation_id			= html(trim($_POST['designation_id']));
		$designation_name 	= html(trim($_POST['designation_name']));
		$designation_parent = $_POST['parent'];

	  if (trim($_POST['designation_name']) == '')
	  {
	    $error = 'You cannot submit the form leaving designation name empty.
	        Click &lsquo;back&rsquo; and try again.';
	    include $path . '_includes/error.html.php';
	    exit();
	  }
	}