<?php 
	include_once '/usr/src/_includes/magicquotes.inc.php'; 
	include_once '/usr/src/_includes/helpers.inc.php';
	include '/usr/src/_includes/db.inc.php';
	include '/usr/src/_includes/functions.inc.php';

	//fetch HRI foundation day lectures
	try 
	{
		/*$sql = "SELECT talks.id AS id, talk_title AS title, 
							CONCAT_WS(' ', speakers.first_name, speakers.middle_name, speakers.last_name) AS speaker, 
							CONCAT_WS(', ', affiliation.aff_name, affiliation.country) AS affiliation, 
							talks.talk_date AS day, talks.talk_time AS duration, 
							talks.tentative_period AS span
						FROM talks 
						INNER JOIN speakers ON speakers.speaker_id = talks.speaker_id 
						INNER JOIN affiliation ON affiliation.aff_id = talks.aff_id 
						INNER JOIN talk_category_discipline_subgps ON talk_category_discipline_subgps.talk_id = talks.id
						WHERE talk_category_discipline_subgps.talk_category_id = 1
						ORDER BY talks.tentative_period DESC";

		$result = $pdo->query($sql);*/ 
		$talk_category_id = 19;
		$s = get_talks($talk_category_id);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching HRI Triveni Lectures.';
		include $path . '_includes/error.html.php';
		exit();
	}

	/*foreach ($result as $row) 
	{
		$hri_triveni_lectures[] =array(
			'id'          => $row['id'], 
			'title'       => $row['title'], 
			'speaker'     => $row['speaker'], 
			'affiliation' => $row['affiliation'], 
			'day'         => $row['day'], 
			'duration'    => $row['duration'], 
			'span'        => $row['span']);
	}*/

	if ($s->rowCount() > 0) 
	{
		foreach ($s as $row) 
		{
			$hri_foundation_day_lectures[] = array(
				'id' => $row['id'], 
				'title' => $row['title'],
				'speaker' => $row['speaker'],
				'affiliation' => $row['affiliation'], 
				'day' => $row['day'], 
				'duration' => $row['duration'], 
				'tentative_year' => $row['tentative_year']);
		}
		include 'foundation-day.html.php';
	}
	else 
	{
		include 'new_talk.html.php';
	}
