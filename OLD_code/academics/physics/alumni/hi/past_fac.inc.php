<?php

	//list of past faculty 

  try 
	{ 
//		$section_title = 'List of Past Faculty Members';
		$id = 'past_phyfac';
		$discipline = 'Physics';
		$status = 'past Faculty';
		$s = get_alumni_hi($discipline, $status);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching list of phy past PDFs.' . $e->getMessage();
		include $path . 'includes/error.html.php';
		exit();
	}

	if ($s->rowCount() > 0) 
	{
		foreach ($s as $row) 
		{
			$phy_pastfacs[] = array(
				'name' 				=> $row['name'], 
				'desig' 			=> $row['desig'], 
				'affiliation' => $row['affiliation'], 
				'place' 			=> $row['place'], 
				'country' 		=> $row['country'],
				'start_year' 	=> $row['start_year'],
				'end_year' 		=> $row['end_year']);
		}
		include 'past_fac.html.php';
	} 
	else 
	{
		$error = 'At present no members in this category';
		include 'alumni-end-table.inc.html.php';
	}

