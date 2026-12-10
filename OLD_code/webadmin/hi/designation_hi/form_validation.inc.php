<?php 
   //form validation
   if (isset($_POST)) 
   {
	$designation_id = html(trim($_POST['designation_id']));
	$designation_name_hi = html(trim($_POST['designation_name_hi']));

        if (!isset($designation_name_hi) OR $designation_name_hi == '')
    	{
       		$error = 'You cannot submit the form leaving designation name (in hindi) empty.
         	 Click &lsquo;back&rsquo; and try again.';
      		include $path . '_includes/error.html.php';
      		exit();
    	}
   }
