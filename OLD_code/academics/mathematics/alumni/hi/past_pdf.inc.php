<?php
	
	// list of past PDFs

	try 
	{ 
		$section_title = 'List of Past Postdocs &amp; Visiting Scientists';
		$id = 'past_mathpdf';
		$discipline = 'Mathematics';
		$status = 'past PDF';
		$s = get_alumni($discipline, $status);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching list of math past PDFs.' . $e->getMessage();
		include $path . 'includes/error.html.php';
		exit();
	}

	if ($s->rowCount() > 0) 
	{
		foreach ($s as $row) 
		{
			$math_pastpdfs[] = array(
				'name' 				=> $row['name'], 
				'desig' 			=> $row['desig'], 
				'affiliation' => $row['affiliation'], 
				'place' 			=> $row['place'], 
				'country' 		=> $row['country'],
				'start_year' 	=> $row['start_year'],
				'end_year' 		=> $row['end_year']);
		}
		include 'past_pdf.html.php';
	} 
	else 
	{
		$error = 'No students in this category.';
		include 'alumni-end-table.inc.html.php';
	}
