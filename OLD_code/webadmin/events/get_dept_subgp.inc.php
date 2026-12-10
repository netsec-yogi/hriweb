<?php 
	//get the dept of this event
  try 
  {
  	//$meeting_id = $id;

  	//$s = get_dept_subgp($meeting_id); 
    $sql = 'SELECT meetings_discipline_subgp.discipline_id, meetings_discipline_subgp.subgp_id 
            FROM meetings_discipline_subgp 
            WHERE meeting_id = :id';
    $s = $pdo->prepare($sql);
    $s->bindValue(':id', $id);
    $s->execute();
  }
  catch (PDOException $e) 
  {
    $error = 'Error fetching selected dept/subgroups.';
    include $path . '_includes/error.html.php';
    exit();
  }
  foreach ($s as $row)
  {
    $selectedDisciplines[] = $row['discipline_id'];
    $selectedSubgps[] = $row['subgp_id'];
  }

  