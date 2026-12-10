<?php 
	try
	{
		$sql = "SELECT publications.publication_id, publications.pub_title, publications.arxiv_id, publications.arxiv_url,  
										publications.journal_name, publications.link_url, publications.preprint_pub, publications.pub_year, 
							    	authors.top5            
						FROM publications 
						LEFT OUTER JOIN 
							(SELECT pub_authors_link.publication_id AS id, top5 AS top5, author_hri AS author_hri, 
									people.email AS author_email,  people.email2 AS author_email2
						     FROM pub_authors_link 
						     INNER JOIN people on people.id = pub_authors_link.author_hri 
						     WHERE (top5 != '0' AND (people.`email` = :email OR people.email2 = :email)) 
						     GROUP BY pub_authors_link.`publication_id`) AS authors 
						     ON authors.id = publications.publication_id 
							WHERE (authors.author_email = :email OR authors.author_email2 = :email) 
						ORDER BY Top5 ASC LIMIT 5;";
		$s = $pdo->prepare($sql);
		$s->bindValue(':email', $email);
		$s->execute();
	}

	catch (PDOException $e) 
	{
		$error = 'Error fetching selected publications.';
		include $path . include '_includes/error.html.php';
		exit();
	}

	if ($s->rowCount() > 0) 
	{
		foreach ($s as $row) 
		{
			$publications[] = array(
				'publication_id' => $row['publication_id'], 
				'pub_title' => $row['pub_title'], 
				'arxiv_id' => $row['arxiv_id'],
				'arxiv_url' => $row['arxiv_url'],
				'journal_name' => $row['journal_name'],
				'link_url' => $row['link_url'],
				'preprint_pub' => $row['preprint_pub'],
				'pub_year' => $row['pub_year'], 
				'top5' => $row['top5']);
		}

		include 'top_publications.html.php';

	}


