<?php 
	// math alumni 
	// list of successful students
	try 
	{ 
//		$section_title = 'List of Successful Students';
		$id = 'math_alumni';
		$discipline = 'Mathematics';
		$status = 'Alumnus';
		$s = get_alumni_hi($discipline, $status);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching list of math alnmi.' . $e->getMessage();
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
		$error = 'No alumni in Mathematics.';
		include 'alumni-end-table.inc.html.php';
	}

	// list of students who finished their Ph.D. elsewhere

	try 
	{ 
		$section_title = 'उन छात्रों की सूची जिन्होंने अपना पीएचडी कहीं और से पूरा किया';
		$id = 'math_alumni2';
		$discipline = 'Mathematics';
		$status = 'Alumnus (submitted PhD elsewhere)';
		$s = get_alumni_hi($discipline, $status);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching list of math alunmi who finished their Ph.D. elsewhere.' . $e->getMessage();
		include $path . 'includes/error.html.php';
		exit();
	}

	if ($s->rowCount() > 0) 
	{
		foreach ($s as $row) 
		{
			$alumni_submitted_elsewhere[] = array(
				'name' 				=> $row['name'], 
				'desig' 			=> $row['desig'], 
				'affiliation' => $row['affiliation'], 
				'place' 			=> $row['place'], 
				'country' 		=> $row['country'],
				'start_year' 	=> $row['start_year'],
				'end_year' 		=> $row['end_year']);
		}
		include 'alumni_submitted_elsewhere.html.php';
	} 
	else 
	{
		$error = 'No students in this category.';
		include $path . 'includes/error.inc.html.php';
	}

	// list of visiting students who finished their Ph.D. under HRI faculty

	try 
	{ 
		$section_title = 'एचआरआई संकाय के तहत अपनी पीएचडी पूरी करने वाले आगंतुक छात्रों की सूची';
		$id = 'visitors_phd';
		$discipline = 'Mathematics';
		$status = 'Visitor Submitted PhD with HRI fac';
		$s = get_alumni_hi($discipline, $status);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching list of math visiting students who finished their Ph.D. under HRI faculty.' . $e->getMessage();
		include $path . 'includes/error.html.php';
		exit();
	}

	if ($s->rowCount() > 0) 
	{
		foreach ($s as $row) 
		{
			$visitors_phd[] = array(
				'name' 				=> $row['name'], 
				'desig' 			=> $row['desig'], 
				'affiliation' => $row['affiliation'], 
				'place' 			=> $row['place'], 
				'country' 		=> $row['country'],
				'start_year' 	=> $row['start_year'],
				'end_year' 		=> $row['end_year']);
		}
		include 'visitors_phd.html.php';
	} 
	else 
	{
		$error = 'No students in this category.';
		include 'alumni-end-table.inc.html.php';
	}

	
