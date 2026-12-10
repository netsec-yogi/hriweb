<?php 
	//connect to the database
	include '/usr/src/_includes/db.inc.php';

	//display past tenders

	try 
	{
		
		$s = tenders_all_expired();

	} 
	catch (PDOException $e) 
	{
	   $error = 'Error fetching names: ' . $e->getMessage();
		include $path . '_includes/error.html.php';
		exit();
	} 

	// foreach ($result as $row) 
	foreach ($s as $row) 
	{
		$tenders[] = array(
			'id' => $row['id'],
			'description' => $row['description'], 
			'tender_category' => $row['tender_category'],
			'file_path' => $row['file_path'], 
			'file_name' => $row['file_name'],
			'sub_date' => $row['sub_date'],
			'sub_time' => $row['sub_time'],
			'open_date' => $row['open_date'], 
			'open_time' => $row['open_time'],
			'ext_date' => $row['ext_date'], 
			'ext_time' => $row['ext_time']);
	}
				
  include 'tenders-old.html.php'; 	
			
?>
