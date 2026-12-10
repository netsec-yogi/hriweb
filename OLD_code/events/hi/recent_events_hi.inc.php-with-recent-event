<?php
//display recent Events

try
{
	$s = recent_events_hi();
}
 catch (PDOException $e) {
	$error = 'Error fetching recent meetings: ';
	include $path.'_includes/error.html.php';
	exit();
}

if ($s->rowCount() > 0) {
	foreach ($s as $row) {
		$recent_events_hi[] = array(
			'meeting_name_hi' => $row['meeting_name_hi'],
			'start_date'      => $row['start_date'],
			'end_date'        => $row['end_date'],
			'cont_start_date' => $row['cont_start_date'],
			'cont_end_date'   => $row['cont_end_date'],
			'meeting_url'     => $row['meeting_url'],
			'description_hi'  => $row['description_hi']);
	}

	include $path.'events/hi/recent_events_hi.html.php';
}

?>
