<?php 
	//fetch list of affiliations without contenation
	try 
	{
		$s = get_speakers();
	}
	catch (PDOException $e)
	{
		$error = 'Error fetching the list of speakers from the database.';
		include $path . '_includes/error.html.php';
		exit();
	}
	
	foreach ($s as $row) 
	{
		$speakers[] = array(
			'speaker_id' 	=> $row['speaker_id'], 
			'first_name' 	=> $row['first_name'], 
			'first_name_hi' 	=> $row['first_name_hi'], 
			'middle_name' => $row['middle_name'],
			'middle_name_hi' => $row['middle_name_hi'],
			'last_name' 	=> $row['last_name'],
			'last_name_hi' 	=> $row['last_name_hi'],
			'name' 				=> $row['name']);
	}
