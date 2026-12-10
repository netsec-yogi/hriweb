<?php 
	//display the affiliation details
  try
  {
    $speaker_id = html(trim($_POST['speaker_id']));
    $s = edit_speaker($speaker_id);
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching the desired speaker\'s name.';
    include $path . '_includes/error.html.php';
    exit();
  }

  $row = $s->fetch();

  $speaker_id       = $row['speaker_id'];
  $first_name     = $row['first_name'];
  $first_name_hi     = $row['first_name_hi'];
  $middle_name     = $row['middle_name'];
  $middle_name_hi     = $row['middle_name_hi'];
  $last_name     = $row['last_name'];
  $last_name_hi     = $row['last_name_hi'];
  
  
 
