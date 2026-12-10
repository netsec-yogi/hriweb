<?php 
	//form validation
	if (isset($_POST))
	{
		//designation
		$parent_id	= html(trim($_POST['parent_id']));
		$parent_name = html(trim($_POST['parent_name']));
	  if (trim($_POST['parent_name']) == '')
	  {
	    $error = 'You cannot submit the form leaving designation name empty.
	        Click &lsquo;back&rsquo; and try again.';
	    include $path . '_includes/error.html.php';
	    exit();
	  }
	}