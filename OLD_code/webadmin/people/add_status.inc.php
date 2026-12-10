<?php 
  //insert into the link table 'people_status'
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
        $s->bindValue(':people_id', $people_id); 
        $s->bindValue(':designation_id', $designation_id);
        $s->bindValue(':discipline_id', $discipline_id);
        $s->bindValue(':current_status', $_POST['mem_status']);
        $s->execute();
      }
    }
  }
  catch (PDOException $e) 
  {
    $error = 'Error adding details of the designation record.';
    include $path . '_includes/error.html.php';
    exit();
  }
