<?php 
  //add the updated values (posted with form) as a new row
  /**
   * First check whether a row exists with the posted status.
   * If yes, then update, else add a new row
   * Currently, we can add only one affiliation to an alumnus/past member
   */
  try 
  {
    $sql = 'SELECT people_id, designation_id, discipline_id, start_date, till_date, 
                        start_year, till_year, current_status, current_desig_id, current_aff_id 
                FROM people_status 
                WHERE people_id = :people_id AND current_status = :current_status';

    $s = $pdo->prepare($sql);
    $s->bindValue(':people_id', $id);
    $s->bindValue(':current_status', $mem_status);
    $s->execute();
  }
  catch (PDOException $e) 
  {
    $error = 'Error fetching the row with the status entered.';
    include $path . '_includes/error.html.php';
    exit();
  }
  

  if ($s->rowCount() > 0) 
  {
 
    // update details
    try 
    {
      $sql = 'UPDATE people_status SET 
        designation_id = :designation_id, 
        discipline_id = :discipline_id,
        start_year = :start_year,
        till_year = :till_year,
        last_updated = NOW() 
        WHERE people_id = :people_id AND current_status = :current_status';

      $s = $pdo->prepare($sql);
      
      foreach ($_POST['designation'] as $designation_id) 
      {
        foreach ($_POST['discipline'] as $discipline_id) 
        {
          $s->bindValue(':people_id', $id); 
          $s->bindValue(':designation_id', $designation_id);
          $s->bindValue(':discipline_id', $discipline_id);
          $s->bindValue(':current_status', $mem_status);
          $s->bindValue(':start_year', $start_year);
          $s->bindValue(':till_year', $till_year);
	}
      }
      $s->execute();
    }
    catch (PDOException $e) 
    {
      $error = 'Error updating details of the designation/discipline/status record.';
      include $path . '_includes/error.html.php';
      exit();
    }
  }
  else 
  {
    $people_id = $id;
    // add a new row
    include 'add_status.inc.php';
  }
    
