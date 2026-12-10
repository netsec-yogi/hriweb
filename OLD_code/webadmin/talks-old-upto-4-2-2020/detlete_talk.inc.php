<?php 
	//First, delete duplicate entry from the link table, i.e talk_category_discipline_subgps table
  $id = $_POST['id'];
  try 
  {
    $id = $_POST['id'];
    $s = delete_talk_category_discipline_subgp($id);
  }
  catch (PDOException $e) 
  {
    $error = 'Error deleting selected entry from the link table. ' . $e->getMessage();
    include $path .'_includes/error.html.php';
    exit();
  }

  //delete entries from the talks_speaker_affiliation table 
  try 
  {
    $id = $_POST['id'];
    $s = delete_talks_spekaer_affiliation($id);
  }
  catch(PDOException $e) 
  {
    $error = 'Error deleting selected entry from the talks_speaker_affiliation table. ' . $e->getMessage();
    include $path . '_includes/error.html.php';
    exit();
  }

  //Delete entry from the talks table
  try 
  {
    $id = $_POST['id'];
    $s = delete_talk($id);
    $msg = 'Deleted successfully!';
  }
  catch (PDOException $e) 
  {
    $error = 'Error deleting selected entry from the talks table. ' . $e->getMessage();
    include $path . '_includes/error.html.php';
    exit();
  }
  