<?php 

	//fetch HRI Harish-Chandra lectures
	try 
	{
		$talk_category_id = 18;
		$s = get_talks($talk_category_id);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching HRI Harish-Chandra Lectures.';
		include $path . '_includes/error.html.php';
		exit();
	}

	foreach ($s as $row) 
	{
		$hri_harish_chandra_lectures[] =array(
			'id'          => $row['id'], 
			'title'       => $row['title'], 
			'speaker'     => $row['speaker'], 
			'affiliation' => $row['affiliation'], 
			'day'         => $row['day'], 
			'duration'    => $row['duration'], 
			'tentative_year'        => $row['tentative_year']);
	}
	include 'harish-chandra.html.php';
?>
