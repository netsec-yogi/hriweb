<?php 
//build the list of speakers
	try 
	{
		$s = get_speakers();
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching list of speakers. ' . $e->getMessage();
		include $path . '_includes/error.html.php';
		exit();
	}

	if ($speaker_id != '')
	{
		foreach ($s as $row) 
    {
      $speakers[] = array(
        'speaker_id' => $row['speaker_id'], 
        'name' => $row['name'], 
        'selected' => TRUE);
    }
	}
	else 
	{
		foreach ($s as $row) 
		{
			$speakers[] = array(
				'speaker_id' => $row['speaker_id'], 
				'name' => $row['name'],
				'selected' => FALSE);
		}
	}