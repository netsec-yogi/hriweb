<?php 
	
	//connect to the database
	include '/usr/src/_includes/db.inc.php';

	//display current tenders

	try 
	{
		
		$s = tenders_all_current();
	} 
	catch (PDOException $e) 
	{
	   $error = 'Error fetching names: ' . $e->getMessage();
		include $path . '_includes/error.html.php';
		exit();
	} 


	//foreach loop
	if ($s->rowCount() > 0) 
	{
		foreach ($s as $row) 
		{
			$tenders[] = array(
				'id' => $row['id'],
				'tender_category' => $row['tender_category'],
				'description' => $row['description'], 
				'file_path' => $row['file_path'], 
				'file_name' => $row['file_name'],
				'sub_date' => $row['sub_date'],
				'sub_time' => $row['sub_time'],
				'open_date' => $row['open_date'], 
				'open_time' => $row['open_time'],
				'ext_sub_date' => $row['ext_sub_date'], 
				'ext_sub_time' => $row['ext_sub_time'],
				'ext_date' => $row['ext_date'], 
				'ext_time' => $row['ext_time']);
		}
					
		$section_title = 'Previous International Conferences';
	  include 'list-tenders.html.php'; 
	}
	else 
	{
		$error = 'No current tenders.';
		include 'no-current-tenders.html.php';
	}
		
			
