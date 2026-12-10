<?php 
	//news last modified 
	try 
	{
		$s = news_last_updated();
	}
	catch (PDOException $e)
	{
		$error = 'Error fetching last modified time of news.';
		include '_includes/error.html.php';
		exit();
	}

	$row = $s->fetch();
	$news_last_updated = html(trim($row['last_updated']));
	$news_last_updated = strtotime($news_last_updated);

	//events last modified
	try 
	{
		$s = events_last_updated();
	}
	catch (PDOException $e)
	{
		$error = 'Error fetching last modified time of meetings.';
		include '_includes/error.html.php';
		exit();
	}

	$row = $s->fetch();
	$events_last_updated = html(trim($row['last_updated']));
	$events_last_updated = strtotime($events_last_updated);

	//talks last modified
	try 
	{
		$s = talks_last_updated();
	}
	catch (PDOException $e)
	{
		$error = 'Error fetching last modified time of talks.';
		include '_includes/error.html.php';
		exit();
	}

	$row = $s->fetch();
	$talks_last_updated = html(trim($row['last_updated']));
	$talks_last_updated = strtotime($talks_last_updated);

	$file_last_updated = date("d-m-Y @ h:ia", filemtime($file));
	$file_last_updated = filemtime($file);
	
	$lastmod = max($news_last_updated, $events_last_updated, $talks_last_updated, $file_last_updated);
	$lastmod = date("d-m-Y @ h:ia", $lastmod);

	
	 

	