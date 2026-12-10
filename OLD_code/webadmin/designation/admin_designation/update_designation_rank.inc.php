<?php 
	try 
	{
		$sql = "UPDATE designation SET 
							designation_rank = :designation_rank
						WHERE designation_id = :designation_id";

		$s = $pdo->prepare($sql);
		$s->bindValue(':designation_id', $designation_id);
		$s->bindValue(':designation_rank', $designation_rank);
		$s->execute();
	}
	catch (PDOException $e) 
	{
		$error = 'Error adding/updating the selected designation rank.';
		include $path . '_includes/error.html.php';
		exit();
	}