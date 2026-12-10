<?php 
	//Add new designation
    try
    {
      $sql = 'INSERT INTO designation_parent SET
			          parent_id = :parent_id,
			          parent_name = :parent_name';
      $s = $pdo->prepare($sql);
      $s->bindValue(':parent_id', $parent_id);
      $s->bindValue(':parent_name', $parent_name);
      
      $s->execute();
    }
    catch (PDOException $e)
    {
      $error = 'Error adding details.';
      include $path . '_includes/error.html.php';
      exit();
    }