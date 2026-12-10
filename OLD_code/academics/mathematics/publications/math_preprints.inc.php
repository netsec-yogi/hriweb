<?php 
	
	$path = '/var/www/responsive/';
	include_once $path . '_includes/magicquotes.inc.php';
	//connect to the database
	include $path . '_includes/db.inc.php';
	
	//display preprints
	try 
	{
		// first check preprints exists

		$sql = "SELECT COUNT(*) AS count, authors.discipline_id
				FROM publications 
				LEFT OUTER JOIN 
				(SELECT pub_authors_link.`publication_id` AS id, pub_authors_link.discipline_id AS discipline_id,
        	GROUP_CONCAT(CONCAT_WS(' ', last_name, first_name, middle_name) SEPARATOR ', ') 
        	AS author_names, `author_others` AS other_authors, `top5` AS Top5, 
        	author_belong_hri AS author_belong_hri  
					FROM pub_authors_link 
        	INNER JOIN people on people.id = pub_authors_link.author_hri 
        	WHERE author_belong_hri = 'yes' AND pub_authors_link.discipline_id = 1
        	GROUP BY pub_authors_link.`publication_id`) AS authors 
				ON authors.id = publications.publication_id
				WHERE authors.discipline_id = 1 AND preprint_pub = 'preprint' 
					AND nat_intl = 'conference proceedings' 
					AND author_belong_hri = 'yes'
				ORDER BY  `pub_year` DESC";

		if ($result = $pdo->query($sql))
		{
			/* Check the number of rows that match the SELECT statement */

			if ($result->fetchColumn() > 0)
			{

				$sql = "SELECT publications.`publication_id`, publications.`pub_title`, 
						publications.`arxiv_id`, publications.`arxiv_url`, 
		        publications.`journal_name`, publications.`link_url`, 
		        publications.`preprint_pub`, publications.`nat_intl`, 
		        publications.`pub_year`,  
		        authors.author_names, authors.discipline_id, authors.other_authors,  authors.Top5, 
		        authors.author_belong_hri 
						FROM publications 
						LEFT OUTER JOIN 
						(SELECT pub_authors_link.`publication_id` AS id, pub_authors_link.discipline_id AS discipline_id, 
		        	GROUP_CONCAT(CONCAT_WS(' ', last_name, first_name, middle_name) SEPARATOR ', ') 
		        	AS author_names, `author_others` AS other_authors, `top5` AS Top5, 
		        	author_belong_hri AS author_belong_hri  
							FROM pub_authors_link 
		        	INNER JOIN people on people.id = pub_authors_link.author_hri 
		        	WHERE author_belong_hri = 'yes' AND pub_authors_link.discipline_id = 1
		        	GROUP BY pub_authors_link.`publication_id`) AS authors 
						ON authors.id = publications.publication_id
						WHERE authors.discipline_id = 1 
							AND (preprint_pub = 'preprint') 
							AND author_belong_hri = 'yes'
						ORDER BY  `pub_year` DESC";

				$result = $pdo->query($sql); 

				foreach ($result as $row) 
				{
					$preprints[] = array(	

						'publication_id' => $row['publication_id'],
						'author_name' => $row['author_names'], 
						'pub_title' => $row['pub_title'],
						'arxiv_id' => $row['arxiv_id'], 
						'arxiv_url' => $row['arxiv_url'], 
						'journal_name' => $row['journal_name'], 
						'link_url' => $row['link_url'],
						'pub_year' => $row['pub_year'],
						'author_names' => $row['author_names'],
						'other_authors' => $row['other_authors'], 
						'Top5' => $row['Top5']);
				} 

				$section_title = 'Preprints'; 
				$id = 'preprints';
				include 'math_preprints.html.php';
			}
		}
	} 
	catch (PDOException $e) 
	{
	   $error = 'Error fetching preprints: ' . $e->getMessage();
		include $path . '_includes/error.html.php';
		exit();
	} 

	
	
?>

