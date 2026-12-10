<?php 
	//update the top5 rating 
	try 
	{
		$sql = 'UPDATE pub_authors_link SET 
						top5 = :top5 
						WHERE publication_id = :publication_id AND author_hri = :author_hri'; 

		$s = $pdo->prepare($sql);
		$s->bindValue(':publication_id', $publication_id);
		$s->bindValue(':author_hri', $id);
		$s->bindValue(':top5', $Top5);
		$s->execute();
	}
	catch (PDOException $e) 
	{
		$error = 'Error updating top5 rating.';
		include $path . '_includes/error.html.php';
		exit();
	}

	include 'update_last_modified.inc.php';