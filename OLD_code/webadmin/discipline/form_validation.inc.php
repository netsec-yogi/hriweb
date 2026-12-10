<?php 
	//form validation
	if (isset($_POST))
	{
		//discipline
		$discipline_id	= html(trim($_POST['discipline_id']));
		$discipline_name = html(trim($_POST['discipline_name']));
	  if (trim($_POST['discipline_name']) == '')
	  {
	    $error = 'You cannot submit the form leaving designation name empty.
	        Click &lsquo;back&rsquo; and try again.';
	    include $path . '_includes/error.html.php';
	    exit();
	  }
	}