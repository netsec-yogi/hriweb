<?php 
	//update the file path 
	try 
	{
		$sql = "UPDATE tenders SET 
							file_path = :file_path 
						WHERE tender_id = :tender_id";
		$s = $pdo->prepare($sql);
		$s->bindValue(':tender_id', $tender_id);
		$s->bindValue(':file_path', $file_path);
		$s->execute();
	}
	catch (PDOException $e) 
	{
		$error = 'Error updating the file path in the database.';
		include $path . '_includes/error.html.php';
		exit();
	}