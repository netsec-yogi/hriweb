<?php 
	//update tender
	try 
	{
		$s = delete_tender($tender_id);
	}
	catch (PDOException $e) 
	{
		$error = 'Error deleting the selected tender.' . $e->getMessage();
		include $path . '_includes/error.html.php';
		exit();
	}
