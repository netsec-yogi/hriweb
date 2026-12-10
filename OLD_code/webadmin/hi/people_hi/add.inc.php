<?php 
	try 
	{
		$id = $_POST['id'];
		$s = get_current_members_hi($id);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching the name to be translated.';
		include $path . '_includes/error.html.php';
		exit();
	}

	$row = $s->fetch();
	$first_name = $row['first_name'];
  	$middle_name = $row['middle_name'];
        $last_name = $row['last_name'];
  	$first_name_hi = $row['first_name_hi'];
  	$middle_name_hi = $row['middle_name_hi'];
 	$last_name_hi = $row['last_name_hi'];
