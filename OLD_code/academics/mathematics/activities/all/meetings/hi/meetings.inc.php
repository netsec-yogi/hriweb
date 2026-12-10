<?php 
	
	include_once '/usr/src/_includes/magicquotes.inc.php'; 
	include_once '/usr/src/_includes/helpers.inc.php';
	include_once '/usr/src/_includes/functions.inc.php';
	//connect to the database
	include '/usr/src/_includes/db.inc.php';

	//display past meetings in mathemmatics (this excludes past SPIMs/VSSPs)

	try 
	{
		
		$discipline_id = 1;
		// $s = list_events($discipline_id);
                // modified on 3-2-2020 for hindi - Sanjai 
		$s = list_events_hi($discipline_id);

	} 
	catch (PDOException $e) 
	{
	   $error = 'Error fetching nath events.' . $e->getMessage();
		include $path . '_includes/error.html.php';
		exit();
	} 

	if ($s->rowCount() > 0) 
	{
		foreach ($s as $row) 
		{
			$meetings[] = array(
				'id' => $row['id'],
				'meeting_name' => $row['meeting_name'], 
				'start_date' => $row['start_date'],
				'end_date' => $row['end_date'], 
				'cont_start_date' => $row['cont_start_date'], 
				'cont_end_date' => $row['cont_end_date'], 
				'approx_time' => $row['approx_time'],
				'meeting_url' => $row['meeting_url']);
		}
					
	  include $path . 'academics/meetings-hi.html.php'; 	
	}		
?>
