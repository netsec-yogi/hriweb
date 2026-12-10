<?php
//display upcoming Events

try
{
	// $s = upcoming_events();
	// modified on 3-2-2020 - Sanjai
	$s = upcoming_events_hi();
}
 catch (PDOException $e) {
	$error = 'Error fetching upcoming meetings: ';
	include $path.'_includes/error.html.php';
	exit();
}

if ($s->rowCount() > 0) {
	foreach ($s as $row) {
		$events[] = array(
			'meeting_name'    => $row['meetingname'],
			'start_date'      => $row['startdate'],
			'end_date'        => $row['enddate'],
			'cont_start_date' => $row['cont_startdate'],
			'cont_end_date'   => $row['cont_enddate'],
			'meeting_url'     => $row['meetingurl'],
			'description'     => $row['descriptions']);
	}

	include $path.'events/hi/events_hi.html.php';
}
//uncomment the following if "No events this week" is to be displayed
/**
else {
$msg = 'इस महीने में कोई सम्मेलन / कार्यशाला निर्धारित नहीं है। No conference/workshop scheduled in this month.';
include 'no-events_hi.html.php';
}
 **/
?>
