<?php
//display recent Events

try
{
	$s = recent_events();
}
 catch (PDOException $e) {
	$error = 'Error fetching recent meetings: ';
	include $path.'_includes/error.html.php';
	exit();
}

if ($s->rowCount() > 0) {
	foreach ($s as $row) {
		$recent_events[] = array(
			'meeting_name'    => $row['meeting_name'],
			'start_date'      => $row['start_date'],
			'end_date'        => $row['end_date'],
			'cont_start_date' => $row['cont_start_date'],
			'cont_end_date'   => $row['cont_end_date'],
			'meeting_url'     => $row['meeting_url'],
			'description'     => $row['description']);
	}

	include $path.'events/recent_events.html.php';
}

?>
