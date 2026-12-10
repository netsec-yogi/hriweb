<?php 
	try 
	{		
		$s = delete_status($id, $mem_status_id);
	}
	catch (PDOException $e) 
	{
		$error = 'Error deleting the selected information.' . $e->getMessage();
		include $path . '_includes/error.html.php';
		exit();
	}