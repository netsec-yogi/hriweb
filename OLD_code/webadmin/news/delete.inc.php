<?php 
	// Delete new
  try
  {
    $sql = 'DELETE FROM news WHERE news_id = :news_id';
    $s = $pdo->prepare($sql);
    $s->bindValue(':news_id', $_POST['news_id']);
    $s->execute();
  }
  catch (PDOException $e)
  {
    $error = 'Error deleting news item.';
    include $path . '_includes/error.html.php';
    exit();
  }
