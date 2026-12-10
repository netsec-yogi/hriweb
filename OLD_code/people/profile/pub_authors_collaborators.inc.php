<?php 
	try 
	{
		$sql = "SELECT pub_authors_link.publication_id AS id,
								    GROUP_CONCAT(DISTINCT author_hri SEPARATOR ' ') AS authors_id,
				GROUP_CONCAT(DISTINCT CONCAT_WS(' ', first_name, `middle_name`, last_name) SEPARATOR ', ') AS authors_hri, 
								    author_others AS author_others
						FROM
				    pub_authors_link
				    INNER JOIN people ON people.id = pub_authors_link.author_hri
						WHERE pub_authors_link.publication_id = :publication_id";
		$s = $pdo->prepare($sql);
		$s->bindValue(':publication_id', $publication_id);
		$s->execute();
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching authors and collaborators.';
		include 'error.html.php';
		exit();
	}

	$authors = $s->fetch();

	$authors_hri = html(trim($authors['authors_hri']));
	$author_others = html(trim($authors['author_others']));

	
	
