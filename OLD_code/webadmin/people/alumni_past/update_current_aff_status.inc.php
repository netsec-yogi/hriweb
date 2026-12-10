<?php 
  //add the posted values 
  /**
   * Update the row which shows the status is NOT current
   */
    try 
    {
      
      $sql = 'UPDATE people_status SET 
        current_desig_id = :current_desig_id,
        current_aff_id = :current_aff_id,
        last_updated = NOW() 
        WHERE people_id = :people_id AND current_status = :current_status';

      $s = $pdo->prepare($sql);
      foreach ($_POST['cur_desig'] as $current_desig_id) 
      {
        foreach ($_POST['affiliation'] as $current_aff_id) 
        {
          $s->bindValue(':people_id', $id);
          $s->bindValue(':current_desig_id', $current_desig_id);
          $s->bindValue(':current_aff_id', $current_aff_id);
          $s->bindValue(':current_status', $mem_status);
        }
      }
      $s->execute();
    }
    catch (PDOException $e) 
    {
      $error = 'Error adding current designation/affiliation.';
      include $path . '_includes/error.html.php';
      exit();
    }
    
