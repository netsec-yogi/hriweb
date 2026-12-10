<?php 
	$path = '/var/www/htdocs/'; 
	include_once '/usr/src/_includes/magicquotes.inc.php'; 
	include_once '/usr/src/_includes/helpers.inc.php';
	include '/usr/src/_includes/db.inc.php';

	//fetch HRI Triveni lectures
	try 
	{
		$sql = "SELECT talks.talk_id AS id, talk_title AS title, 
							CONCAT_WS(' ', speakers.first_name, speakers.middle_name, speakers.last_name) AS speaker, 
							CONCAT_WS(', ', affiliation.aff_name, affiliation.country) AS affiliation, 
							DATE_FORMAT(talks.talk_date, '%d-%m-%Y') AS day, talks.talk_time AS duration, 
							talks.tentative_period AS span
						FROM talks 
						INNER JOIN speakers ON speakers.speaker_id = talks.speaker_id 
						INNER JOIN affiliation ON affiliation.aff_id = talks.aff_id 
						INNER JOIN talk_category_discipline_subgps ON talk_category_discipline_subgps.talk_id = talks.talk_id
						WHERE talk_category_discipline_subgps.talk_category_id = 5 
						ORDER BY talks.talk_date DESC";

		$result = $pdo->query($sql);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching HRI Triveni Lectures.';
		include $path . '_includes/error.html.php';
		exit();
	}

	foreach ($result as $row) 
	{
		$phy_colloquia[] =array(
			'id'          => $row['id'], 
			'title'       => $row['title'], 
			'speaker'     => $row['speaker'], 
			'affiliation' => $row['affiliation'], 
			'day'         => $row['day'], 
			'duration'    => $row['duration'], 
			'span'        => $row['span']);
	}
	include 'phy_colloquia.html.php';
?>
