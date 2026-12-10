<?php 
	include_once '/usr/src/_includes/helpers.inc.php';
	include_once '/usr/src/_includes/functions.inc.php';
	include '/usr/src/_includes/magicquotes.inc.php'; 
	include '/usr/src/_includes/db.inc.php';
	require '/usr/src/lib/htmlpurifier-4.6.0/library/HTMLPurifier.auto.php';

	//fetch physics seminars
	try 
	{
		$discipline_id = 1;
		$colloquium_id = 4;
		$s = get_seminars($discipline_id, $colloquium_id); 
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching past seminars in physics.';
		include $path . '_includes/error.html.php';
		exit();
	}

	if ($s->rowCount() > 0)
	{
		foreach ($s as $row) 
		{
			$seminars[] =array(
				'title'       => $row['title'], 
				'speaker'     => $row['speaker'], 
				'affiliation' => $row['affiliation'], 
				'day'         => $row['day'], 
				'span'        => $row['span']);
		}
		include $path . 'academics/seminars.html.php';
	}

	//fetch physics colloquia
	try 
	{
		$discipline_id = 1;
		$colloquium_id = 4;
		$s = get_colloquia($discipline_id, $colloquium_id);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching HRI Triveni Lectures.';
		include $path . '_includes/error.html.php';
		exit();
	}

	if ($s->rowCount() > 0)
	{
		foreach ($s as $row) 
		{
			$colloquia[] =array(
				'title'       => $row['title'], 
				'speaker'     => $row['speaker'], 
				'affiliation' => $row['affiliation'], 
				'day'         => $row['day'], 
				'span'        => $row['span']);
		}
		$discipline = 'Mathematics';
		include $path . 'academics/colloquia.html.php';
	}
?>
