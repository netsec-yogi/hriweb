<?php 

  try 
  {
  	$discipline_id = 2;
    $s = upcoming_dept_events($discipline_id);
  } 
  catch (PDOException $e)
  {
   	$error = 'Error fetching upcoming meetings: ' . $e->getMessage();
		include $path . '_includes/error.html.php';
		exit();
  } 

  if ($s->rowCount() > 0) 
  {
    foreach ($s as $row) 
    {
      $events_discipline[] = array(
        'meeting_name' => $row['meeting_name'], 
        'start_date' => $row['start_date'], 
        'end_date' => $row['end_date'], 
        'cont_start_date' => $row['cont_start_date'], 
        'cont_end_date' => $row['cont_end_date'],
        'meeting_url' => $row['meeting_url'], 
        'description' => $row['description']);
    } 
  
    include $path . 'events/events_discipline.html.php';
  } 
  else 
  {
    $msg = 'No events scheduled.';
    include 'no-events_discipline.html.php';
  }
?>