<?php 
	/** 
    * Remove all existing entries for the member from the 
    * 'meetings_discipline_subgp' table before INSERTing the 
    * updated entries in the form.
    */
  try 
  {
    $sql = 'DELETE FROM meetings_discipline_subgp WHERE meeting_id = :id';
    $s = $pdo->prepare($sql);
    $s->bindValue(':id', $id);
    $s->execute();
  }
  catch (PDOException $e) 
  {
    $error = 'Error removing obsolete department/subgroup entries.' . $e->getMessage();
    include $path . '_includes/error.html.php';
    exit();
  }

  //insert the updated values
  $meeting_id = $id;
  include 'add_meetings_discipline_link.inc.php';

