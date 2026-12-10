<?php 
	try
  {
    $sql = 'INSERT INTO pub_authors_link SET 
            publication_id = :publication_id,
            author_hri = :author_hri, 
            author_others = :author_others, 
            top5 = :top5, 
            author_belong_hri = :author_belong_hri, 
            discipline_id = :discipline_id';
    $s = $pdo->prepare($sql);

    foreach ($_POST['author_hri'] as $author_hri) 
  {
    foreach ($_POST['discipline'] as $discipline_id) 
    {
      $s->bindValue(':publication_id', $publication_id);
      $s->bindValue(':author_hri', $author_hri);
      $s->bindValue('author_others', $author_others);
      $s->bindValue(':top5', $Top5);
      $s->bindValue(':author_belong_hri', $author_belong_hri);
      $s->bindValue('discipline_id', $discipline_id);
      $s->execute();
    }
  }

  }
  catch (PDOException $e) 
  {
    $error = 'Error inserting details into pub_authors_link table. ' . $e->getMessage();
    include $path . '_includes/error.html.php';
    exit();
  }