<?php 
	//form validation
	if (isset($_POST))
	{
		//talk_category
		$talk_category_id	= html(trim($_POST['talk_category_id']));
		$talk_category_name = htmlpurify(trim($_POST['talk_category_name']));
		$talk_category_name_hi = htmlpurify(trim($_POST['talk_category_name_hi']));
	  if (trim($_POST['talk_category_name']) == '')
	  {
	    $error = 'You cannot submit the form leaving talk category name empty.
	        Click &lsquo;back&rsquo; and try again.';
	    include $path . '_includes/error.html.php';
	    exit();
	  }
	}
