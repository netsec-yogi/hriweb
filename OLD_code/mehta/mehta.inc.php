<?php 
	include_once '/usr/src/_includes/magicquotes.inc.php'; 
	include_once '/usr/src/_includes/helpers.inc.php';
	include '/usr/src/_includes/db.inc.php';
	include_once '/usr/src/_includes/functions.inc.php';

	//fetch HRI Triveni lectures
	try 
	{
		$talk_category_id = 2;
		$s = get_talks($talk_category_id); 
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching HRI Mehta Lectures.';
		include $path . '_includes/error.html.php';
		exit();
	}

	foreach ($s as $row) 
	{
		$hri_mehta_lectures[] =array(
			'id'          => $row['id'], 
			'title'       => $row['title'], 
			'speaker'     => $row['speaker'], 
			'affiliation' => $row['affiliation'], 
			'day'         => $row['day'], 
			'duration'    => $row['duration'], 
			'tentative_year'        => $row['tentative_year']);
	}
	include 'mehta.html.php';
?>
