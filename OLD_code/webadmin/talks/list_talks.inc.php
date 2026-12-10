<?php  
	// Display the list
	try
  {
    
    $s = get_talks($talk_category_id);   
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching list of HRI colloquia from the database!';
    include 'error.html.php';
    exit();
  }
	
	
  
  if ($s->rowCount() > 0)
  {
  	foreach ($s as $row)
    {
      $talks[] = array(
        'id' => $row['id'], 
        'title' => $row['title'], 
        'speaker' => $row['speaker'],  
        'affiliation' => $row['affiliation'],  
        'day' => $row['day'], 
        'talk_time' => $row['talk_time'],
        'tentative_year' => $row['tentative_year']); 
    }
    include 'list_talks.html.php';
  }
  else 
  {
  	include 'new_talk.html.php'; 

  }