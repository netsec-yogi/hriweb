<?php 
	//form validation
	if(isset($_POST)) 
	{
		$id 						= html(trim($_POST['id']));
		$first_name_hi 	= html(trim($_POST['first_name_hi']));
		$middle_name_hi = html(trim($_POST['middle_name_hi']));
		$last_name_hi 	= html(trim($_POST['last_name_hi']));

		if (!isset($last_name_hi)) 
		{
			$error = 'Last name is mandatory. If the member does not have surname, enter his/her name here.
								Click &lsquo;back&rsquo; and try again.';
			include $path . '_includes/error.html.php';
			exit();
		}

	}