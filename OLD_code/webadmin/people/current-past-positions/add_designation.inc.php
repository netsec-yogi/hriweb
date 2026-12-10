<?php
	//insert data into the link table 'people_status'
  try 
  {
    $sql = 'INSERT INTO people_status SET 
      people_id = :people_id,
      designation_id = :designation_id, 
      discipline_id = :discipline_id,
      subgp_id = :subgp_id,
      start_date = :start_date,
      till_date = :till_date,
      current_status = :current_status, 
      last_updated = NOW()';

    $s = $pdo->prepare($sql);

    if ($subgp != '') 
    {
    	foreach ($discipline as $discipline_id) 
	    {
	      foreach ($subgp as $subgp_id) 
	      {
	        $s->bindValue(':people_id', $id); 
	        $s->bindValue(':designation_id', $designation_id);
	        $s->bindValue(':discipline_id', $discipline_id);
	        $s->bindValue(':subgp_id', $subgp_id);
	        $s->bindValue(':start_date', $start_date);
	        $s->bindValue(':till_date', $till_date);
	        $s->bindValue(':current_status', $mem_status);
	        $s->execute();
	      }
	    }
    }
    else 
    {
    	foreach ($_POST['discipline'] as $discipline_id) 
    	{
    		$s->bindValue(':people_id', $id); 
        $s->bindValue(':designation_id', $designation_id);
        $s->bindValue(':discipline_id', $discipline_id);
        $s->bindValue(':subgp_id', $subgp);
        $s->bindValue(':start_date', $start_date);
        $s->bindValue(':till_date', $till_date);
        $s->bindValue(':current_status', $mem_status);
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