<?php 
	
	include_once '/usr/src/_includes/magicquotes.inc.php'; 
	include_once '/usr/src/_includes/helpers.inc.php';
	//connect to the database
	include '/usr/src/_includes/db.inc.php';

	//display past meetings in mathemmatics (this excludes past SPIMs/VSSPs)

	try 
	{
		
		$sql = "SELECT `tender_id` AS id, `ref_no` AS ref_no, `tender_content` AS description, 
							`file_path` AS file_path, `file_data` AS file_name, 
				      DATE_FORMAT(`tender_sub_date`, '%d-%m-%Y') AS sub_date, 	   
				      DATE_FORMAT(`tender_sub_date`,'%H:%i:%s') AS sub_time, 
				      DATE_FORMAT(`tender_open_date`,'%d-%m-%Y') AS open_date, 
				      DATE_FORMAT(`tender_open_date`,'%H:%i:%s') AS open_time, 
				      DATE_FORMAT(`tender_ext_date`,'%d-%m-%Y') AS ext_date, 
				      DATE_FORMAT(`tender_ext_date`,'%H:%i:%s') AS ext_time 
						FROM tenders
						WHERE TIMEDIFF(`tender_open_date`, NOW())>=0 OR TIMEDIFF(`tender_ext_date`, NOW())>=0 
						ORDER BY tender_open_date ASC";

		// $result = $pdo->query($sql); 
		$s = $pdo->prepare($sql); 
		$s->execute();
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
				'ref_no' => $row['ref_no'],
				'description' => $row['description'], 
				'file_path' => $row['file_path'], 
				'file_name' => $row['file_name'],
				'sub_date' => $row['sub_date'],
				'sub_time' => $row['sub_time'],
				'open_date' => $row['open_date'], 
				'open_time' => $row['open_time'],
				'ext_date' => $row['ext_date'], 
				'ext_time' => $row['ext_time']);
		}
					
		$section_title = 'Previous International Conferences';
	  include 'tenders-hi.html.php'; 
	}
	else 
	{
		$error = '<p>No current tenders.</p> <p><a href="/responsive/archives/">View Archive </a></p>';
		echo $error;
	}
		
			
?>
