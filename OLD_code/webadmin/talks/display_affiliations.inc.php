<?php 
	
	//build the list of affiliations
	try 
	{
		$s = get_affiliations();
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching list of affiliations. ' . $e->getMessage();
		include $path . '_includes/error.html.php';
		exit();
	}

	foreach ($s as $row) 
	{
		$affiliations[] = array(
			'aff_id' => $row['aff_id'], 
			'affiliation_name' => $row['affiliation_name'],
			'aff_acronym' => $row['aff_acronym']);
	}
