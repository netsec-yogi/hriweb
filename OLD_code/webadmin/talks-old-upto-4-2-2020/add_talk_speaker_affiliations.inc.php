<?php 
  //insert into talks_speaker_affiliation table (to give provision for multiple affiliation to a speaker)
  try 
  {
    $s = insert_talks_speaker_affiliation($id, $speaker_id, $affiliation_name);
            
    foreach ($affiliation_name as $key => $value) 
    {
        $s->bindValue(':talk_id', $id);
        $s->bindValue(':speaker_id', $speaker_id);
        $s->bindValue(':aff_id', $value);
    }
    $s->execute();

  }
  catch (PDOException $e) 
  {
    $error = 'Error adding speaker\'s affiliation. ' . $e->getMessage();
    include $path . '_includes/error.html.php';
    exit();
  }
