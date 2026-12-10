<?php 
	// phy alumni 
	// list of successful students
	try 
	{ 
	    // 	$section_title = 'List of Successful Students';
		$id = 'phy_alumni';
		$discipline = 'Physics';
		$status = 'Alumnus';
		$s = get_alumni($discipline, $status);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching list of phy alnmi.' . $e->getMessage();
		include $path . 'includes/error.html.php';
		exit();
	}

	if ($s->rowCount() > 0) 
	{
		foreach ($s as $row) 
		{
			$alumni[] = array(
				'name' 				=> $row['name'], 
				'desig' 			=> $row['desig'], 
				'affiliation' => $row['affiliation'], 
				'place' 			=> $row['place'], 
				'country' 		=> $row['country'],
				'start_year' 	=> $row['start_year'],
				'end_year' 		=> $row['end_year']);
		}
		include 'alumni_table.html.php';
	} 
	else 
	{
		$error = 'No alumni in so far or the page is getting updated.';
		include 'alumni-end-table.inc.html.php';
	}
