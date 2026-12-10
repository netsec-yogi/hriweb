<?php 
	//Add new discipline
    try
    {
      $sql = 'INSERT INTO discipline SET
			          discipline_id = :discipline_id,
			          discipline_name = :discipline_name';
      $s = $pdo->prepare($sql);
      $s->bindValue(':discipline_id', $discipline_id);
      $s->bindValue(':discipline_name', $discipline_name);
      
      $s->execute();
    }
    catch (PDOException $e)
    {
      $error = 'Error adding details in discipline table.';
      include $path . '_includes/error.html.php';
      exit();
    }