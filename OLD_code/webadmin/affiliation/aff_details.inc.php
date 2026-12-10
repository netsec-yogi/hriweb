<?php 
	//fetch list of affiliations without contenation
	try 
	{
		$s = get_aff_details();
	}
	catch (PDOException $e)
	{
		$error = 'Error fetching the list of affiliations.';
		include $path . '_includes/error.html.php';
		exit();
	}
	
	foreach ($s as $row) 
	{
		$affiliations = array(
			'aff_id' => $row['aff_id'], 
			'aff_name' => $row['aff_name'], 
			'aff_name_hi' => $row['aff_name_hi'], 
			'place' => $row['place'], 
			'place_hi' => $row['place_hi'], 
			'country' => $row['country'],
			'country_hi' => $row['country_hi'],
			'aff_acronym' =>$row['aff_acronym'],
			'aff_acronym_hi' =>$row['aff_acronym_hi']);
	}

	
