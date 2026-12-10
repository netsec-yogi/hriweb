<?php 

  include_once '/usr/src/_includes/helpers.inc.php';
  include_once '/usr/src/_includes/functions.inc.php';
  include '/usr/src/_includes/magicquotes.inc.php';
  include '/usr/src/_includes/db.inc.php';


  //display upcoming talks

  try 
  {
    $discipline_id = 1;
    $s = upcoming_dept_talks($discipline_id);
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
      $talks_discipline[] = array(
        'day' => $row['day'], 
        'category' => $row['category'],
        'speaker_name' => $row['speaker_name'],
        'affiliation' => $row['affiliation'], 
        'abs_url' => $row['abs_url'], 
        'talk_title' => $row['talk_title']);
    } 
  
    include $path . 'talks/talks_discipline.html.php';
  } 
  else 
  {
    $msg = 'No talks this week.';
    include 'no-talks_discipline.html.php';
  }
?>
