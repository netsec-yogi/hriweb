<?php 
  //display upcoming talks

  try 
  {
  	$s = upcoming_talks_hi();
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
      $talks[] = array(
        'day' => $row['day'], 
        'category' => $row['category'],
        'speaker_name' => $row['speaker_name'],
        'affiliation' => $row['affiliation'], 
        'abs_url' => $row['abs_url'], 
        'talk_title' => $row['talk_title']);
    } 
  
    include $path . 'talks/hi/talks.html.php';
  } 
  else 
  {
    $msg = 'इस सप्ताह कोई कार्यक्रम / संगोष्ठी / कोलोकिआ नहीं है।';
    include 'no-talks.html.php';
  }
?>
