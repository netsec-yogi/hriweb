<?php  
	//update the link table (talks_speaker_affiliation)
  /** 
  * Remove all existing entries for the member from the 
  * 'talks_speaker_affiliation' table before INSERTing the 
  * updated entries in the form.
  */
  try 
  {
    $s = delete_talks_spekaer_affiliation($id);
  }
  catch(PDOException $e) 
  {
    $error = 'Error deleting absolete entry from the talks_speaker_affiliation table. ' . $e->getMessage();
    include $path . '_includes/error.html.php';
    exit();
  }
  //insert the updated values
  if (isset($_POST['affiliation_name'])) 
   { 
      include 'add_talk_speaker_affiliations.inc.php';
   
   }

