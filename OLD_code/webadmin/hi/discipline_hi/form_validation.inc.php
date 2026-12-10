<?php 
	//form validation
	if (isset($_POST)) 
	{
		$discipline_id = html(trim($_POST['discipline_id']));
		$discipline_name_hi = html(trim($_POST['discipline_name_hi']));

		if (!isset($discipline_name_hi) OR $discipline_name_hi == '')
    		{
      			$error = 'You cannot submit the form leaving discipline name (in hindi) empty.
          		Click &lsquo;back&rsquo; and try again.';
      			include $path . '_includes/error.html.php';
      			exit();
    		}
	}
