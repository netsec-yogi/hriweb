<?php 
  try 
  {
    $sql = 'SELECT mem_status.mem_status_id AS id, 
      mem_status.present_status AS status
      FROM mem_status'; 
      $result = $pdo->query($sql);
  } 
  catch (PDOException $e) 
  {
    $error = 'Error fetching mem_status: ' . $e->getMessage(); 
    include $path . '_includes/error.html.php';
    exit();
  }

  foreach ($result as $row) {
    $position[] = array(
      'id' => $row['id'], 
      'status' => $row['status']);
  }

?>
