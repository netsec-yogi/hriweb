<?php  
	//fetch the role
	try
	{
		$id = $_SESSION['id'];
		$s = get_user($id);
	}
	catch (PDOException $e) 
	{
		$error = 'Some serious error. contact your administrator.';
		include $path . '_includes/error.html.php';
		exit();
	}

	$row = $s->fetch();
	$role = $row['role_id'];