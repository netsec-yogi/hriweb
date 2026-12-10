<?php 
	//Add new speaker
    try
    {
      $s = add_speaker($speaker_id, $first_name, $first_name_hi, $middle_name, $middle_name_hi, $last_name, $last_name_hi, $uploaded_by);
    }
    catch (PDOException $e)
    {
      $error = 'Error adding the name of the speaker.' . $e->getMessage();
      include $path . '_includes/error.html.php';
      exit();
    }
