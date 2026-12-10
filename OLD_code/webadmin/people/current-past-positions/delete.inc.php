<?php 
	// Delete the selected designation for the given member
	try 
	{
			$s = delete_designation_details($id, $designation_id);
	}
	catch (PDOException $e)
	{
		$error = 'Error deleting the selected designation of this member.';
		include $path . '_includes/error.html.php';
		exit();
	}