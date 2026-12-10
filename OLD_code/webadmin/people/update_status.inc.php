<?php 
  //insert into the link table 'people_status'
  /**
   * First check for previous entry and make it as 'past position';
   * then, insert the updated values in new row
   */
  // select the row related to the member which reads the member's status as current
  try 
  {
    $sql = 'SELECT people_id, designation_id, discipline_id, current_status 
            FROM people_status 
            WHERE people_id = :people_id AND current_status = 1';

    $s = $pdo->prepare($sql);
    $s->bindValue(':people_id', $_POST['id']);
    $s->execute();
  }
  catch (PDOException $e) 
  {
    $error = 'Error fetching obsolete details of the member.';
    include $path . '_includes/error.html.php';
    exit();
  }

  $designation_id = '';
  $discipline_id = '';
  $current_status = '';

  $count = $s->rowCount();
  
  if ($count > 0)
  {
    $row = $s->fetch();
    $id = $row['people_id'];
    $designation_id = $row['designation_id'];
    $discipline_id = $row['discipline_id'];
    $current_status = $row['current_status'];
  }

  if (($count > 0) && ($designation_id != $_POST['designation']) && 
      ($discipline_id != $_POST['discipline']) && ($current_status != $_POST['mem_status']))
  {
    if (($designation_id != $_POST['designation']) || ($discipline_id != $_POST['discipline'])) 
    {
      // Update this row with value equivalent for 'previous position' for current_status
      try 
      {
        $current_status = 26;
        $sql = 'UPDATE people_status SET 
                current_status = :current_status 
                WHERE people_id = :people_id AND 
                  designation_id = :designation_id AND discipline_id = :discipline_id';
        $s = $pdo->prepare($sql);
        $s->bindValue(':people_id', $id);
        $s->bindValue(':designation_id', $designation_id);
        $s->bindValue(':discipline_id', $discipline_id);
        $s->bindValue(':current_status', $current_status);
        $s->execute();
      }
      catch (PDOException $e) 
      {
        $error = 'Error updating obsolete details of the member.';
        include $path . '_includes/error.html.php';
        exit();
      }

      //add the updated values (posted with form) as a new row
      try 
      {
        $sql = 'INSERT INTO people_status SET 
          people_id = :people_id,
          designation_id = :designation_id, 
          discipline_id = :discipline_id,
          current_status = :current_status, 
          last_updated = NOW()';

        $s = $pdo->prepare($sql);
        
        foreach ($_POST['designation'] as $designation_id) 
        {
          foreach ($_POST['discipline'] as $discipline_id) 
          {
            $s->bindValue(':people_id', $_POST['id']); 
            $s->bindValue(':designation_id', $designation_id);
            $s->bindValue(':discipline_id', $discipline_id);
            $s->bindValue(':current_status', $_POST['mem_status']);
            $s->execute();
          }
        }
      }
      catch (PDOException $e) 
      {
        $error = 'Error adding details of the designation record.' . $e->getMessage();
        include $path . '_includes/error.html.php';
        exit();
      }
    }  
  }
  
