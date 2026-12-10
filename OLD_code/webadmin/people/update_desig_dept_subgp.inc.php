<?php 
   /** 
    * Remove all existing entries for the member from the 
    * 'mem_desig_discipline' table before INSERTing the 
    * updated entries in the form.
    */

  try 
  {
    $sql = 'DELETE FROM mem_desig_discipline WHERE people_id = :id';
    $s = $pdo->prepare($sql);
    $s->bindValue(':id', $_POST['id']);
    $s->execute();
  }
  catch (PDOException $e) 
  {
    $error = 'Error removing obsolete designation or department entries'.
    include $path . '_includes/error.html.php';
    exit();
  }

  if (isset($_POST['designation']) && isset($_POST['discipline']) && isset($_POST['subgp'])) 
  {
    //insert the updated values
    
    try
    {
       $sql = 'INSERT INTO mem_desig_discipline SET
            people_id = :people_id,
            discipline_id = :discipline_id,
            designation_id = :designation_id,
            subgp_id = :subgp_id, 
            current_status = :current_status' ;
        $s = $pdo->prepare($sql);

        foreach ($_POST['designation'] as $designation_id)
        {
          foreach ($_POST['discipline'] as $discipline_id) 
          {
            foreach ($_POST['subgp'] as $subgp_id)
            {
              $s->bindValue(':people_id', $_POST['id']);
              $s->bindValue(':designation_id', $designation_id);
              $s->bindValue(':discipline_id', $discipline_id);
              $s->bindValue(':subgp_id', $subgp_id);
              $s->bindValue(':current_status', $_POST['mem_status']);
              $s->execute(); 
            }
          }
        }
    }
    catch (PDOException $e)
    {
      $error = 'Error updating details in the link table. ' . $e->getMessage();
      include $path . '_includes/error.html.php';
      exit();
    }
  }

  elseif (isset($_POST['designation']) || isset($_POST['discipline'])) 
  {
    //insert the updated values
    
    try
    {
       $sql = 'INSERT INTO mem_desig_discipline SET
            people_id = :people_id,
            discipline_id = :discipline_id,
            designation_id = :designation_id,
            current_status = :current_status' ;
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
      $error = 'Error updating details in the link table. ' . $e->getMessage();
      include $path . '_includes/error.html.php';
      exit();
    }
  }
