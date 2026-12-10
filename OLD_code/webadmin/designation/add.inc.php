<?php 
	//Add new designation
    try
    {
      $sql = 'INSERT INTO designation SET
			          designation_id = :designation_id,
                designation_parent = :designation_parent,
			          designation_name = :designation_name';
      $s = $pdo->prepare($sql);
      $s->bindValue(':designation_id', $designation_id);
      $s->bindValue(':designation_parent', $designation_parent);
      $s->bindValue(':designation_name', $designation_name);
      
      $s->execute();
    }
    catch (PDOException $e)
    {
      $error = 'Error adding details in designation table.';
      include $path . '_includes/error.html.php';
      exit();
    }