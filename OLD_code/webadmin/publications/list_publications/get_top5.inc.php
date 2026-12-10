<?php 
	//get the top5 rating for the particular publication and to that specific author
	try 
	{
		$sql = "SELECT pub_authors_link.publication_id, pub_title, author_hri, top5 
						FROM pub_authors_link 
						INNER JOIN publications ON publications.publication_id = pub_authors_link.publication_id
						WHERE pub_authors_link.publication_id = :publication_id AND author_hri = :author_hri";
		
		$s = $pdo->prepare($sql);
		$s->bindValue(':publication_id', $publication_id);
		$s->bindValue(':author_hri', $id);
		$s->execute();
	}

	catch (PDOException $e) 
	{
		$error = 'Error fetching the desired publication.';
		include $path . '_includes/error.html.php';
		exit();
	}

	$row = $s->fetch();
	$publication_id = $row['publication_id'];
	$pub_title = $row['pub_title'];
	$author_hri = $row['author_hri'];
	$Top5 = $row['top5'];