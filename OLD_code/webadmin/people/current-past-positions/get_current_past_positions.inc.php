<?php 
	try 
	{
			$s = get_current_past_positions($id);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching current and past designation(s) of the requested member.';
	        include $path . '_includes/error.html.php';
    		exit();
	}

	foreach ($s as $row) 
	{
		$desigs[] = array(
			'id' 		 => $row['id'],
			'name'		 => $row['name'],
			'designation_id' => $row['designation_id'],
			'designation' 	 => $row['desig'],
			'rank'		 => $row['rank'],
			'start_date'	 => $row['start_date'],
			'till_date' 	 => $row['till_date'],
			'mem_status'	 => $row['mem_status']);
	}
