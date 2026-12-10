<?php 
	try 
	{
		$s = get_name_en_hi($id);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching the name of the editor of this table.';
		include $path . '_includes/error.html.php';
		exit();
	}

	$row = $s->fetch();
	$name = $row['name'];
