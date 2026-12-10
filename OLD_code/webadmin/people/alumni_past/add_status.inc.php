<?php 
    //insert into the link table 'people_status'
    try 
    {
      $sql = 'INSERT INTO people_status SET 
        people_id = :people_id,
        designation_id = :designation_id, 
        discipline_id = :discipline_id,
        start_year = :start_year,
        till_year = :till_year,
        current_status = :current_status, 
        last_updated = NOW()';

      $s = $pdo->prepare($sql);

      foreach ($_POST['designation'] as $designation_id) 
      {
        foreach ($_POST['discipline'] as $discipline_id) 
        {
          $s->bindValue(':people_id', $people_id);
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
      $error = 'Error adding details of past designation record.';
      include $path . '_includes/error.html.php';
      exit();
    }

  
