<?php 

  //insert the updated values in the link table
  try
  {
    //$meeting_id = $id;
    $sql = 'INSERT INTO meetings_discipline_subgp SET 
          meeting_id = :meeting_id, 
          discipline_id = :discipline_id, 
          math_subgp_id = :math_subgp_id, 
          phy_subgp_id = :phy_subgp_id, 
          subgp_id = :subgp_id';

    $s = $pdo->prepare($sql); 

    if ($subgp != '')
    {
    	foreach ($discipline as $discipline_id) 
    	{
    		foreach ($subgp as $subgp_id) 
    		{
    			$s->bindValue(':meeting_id', $meeting_id);
    			$s->bindValue(':discipline_id', $discipline_id);
    			$s->bindValue(':subgp_id', $subgp_id);
    			$s->bindValue(':phy_subgp_id', $phy_subgp_id);
    			$s->bindValue(':math_subgp_id', $math_subgp_id);
    			$s->execute();
    		}
    	}
    }
    else 
    {
    	foreach ($discipline as $discipline_id) 
    	{
    		$s->bindValue(':meeting_id', $id);
    			$s->bindValue(':discipline_id', $discipline_id);
    			$s->bindValue(':subgp_id', $subgp_id);
    			$s->bindValue(':phy_subgp_id', $phy_subgp_id);
    			$s->bindValue(':math_subgp_id', $math_subgp_id);
    			$s->execute();
    	}
    }        
  }
  catch (PDOException $e)
  {
    $error = 'Error updating details in the link table.' . $e->getMessage();
    include $path . '_includes/error.html.php';
    exit();
  }

