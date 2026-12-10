<?php  
	//insert into the link table 'mem_desig_discipline'
  try 
   {
      $sql = 'INSERT INTO mem_desig_discipline SET
          people_id = :people_id, 
          designation_id = :designation_id,
          discipline_id = :discipline_id,
          subgp_id = :subgp_id,
          current_status = :mem_status';
      $s = $pdo->prepare($sql);
      
      if (isset($_POST['subgp']) && $_POST['subgp'] != '') 
      {
        foreach ($_POST['subgp'] as $subgp_id) 
        {
          foreach ($_POST['designation'] as $designation_id) 
          {
            foreach ($_POST['discipline'] as $discipline_id) 
            {
              $s->bindValue(':people_id', $people_id); 
              $s->bindValue(':designation_id', $designation_id);
              $s->bindValue(':discipline_id', $discipline_id);
              $s->bindValue(':subgp_id', $subgp_id);
              $s->bindValue(':mem_status', $_POST['mem_status']);
            }
          }  
        }
        $s->execute();
      } 
      else 
      {
        $subgp_id = '';
        foreach ($_POST['designation'] as $designation_id) 
        {
          foreach ($_POST['discipline'] as $discipline_id) 
          {
            $s->bindValue(':people_id', $people_id); 
            $s->bindValue(':designation_id', $designation_id);
            $s->bindValue(':discipline_id', $discipline_id);
            $s->bindValue(':subgp_id', $subgp_id);
            $s->bindValue(':mem_status', $_POST['mem_status']);
          }
        }  
        $s->execute();
      }
    }
    catch (PDOException $e)
    {
      $error = 'Error adding details in the link table.';
      include $path . '_includes/error.html.php';
      exit();
    }
