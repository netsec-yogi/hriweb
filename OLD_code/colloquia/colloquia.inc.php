<?php 
	include_once '/usr/src/_includes/magicquotes.inc.php'; 
	include_once '/usr/src/_includes/helpers.inc.php';
	include '/usr/src/_includes/db.inc.php';
	include '/usr/src/_includes/functions.inc.php';

	//fetch HRI colloquia
	try 
	{
		$talk_category_id = 3;
		$s = get_talks($talk_category_id); 
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching HRI Colloquia.';
		include $path . '_includes/error.html.php';
		exit();
	}

	if ($s->rowCount() > 0)
	{
		foreach ($s as $row) 
		{
			$hri_colloquia[] = array(
				'id' => $row['id'], 
				'title' => $row['title'],
				'speaker' => $row['speaker'],
				'affiliation' => $row['affiliation'], 
				'day' => $row['day'], 
				'duration' => $row['duration'], 
				'tentative_year' => $row['tentative_year']);
		}
		include 'colloquia.html.php';
	}

?>
