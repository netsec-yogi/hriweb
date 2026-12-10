<?php 
  //update publications table

  try
  {
    $sql = 'UPDATE publications SET 
      pub_title = :pub_title, 
      arxiv_id = :arxiv_id, 
      arxiv_url = :arxiv_url, 
      journal_name = :journal_name, 
      link_url = :link_url, 
      preprint_pub = :preprint_pub, 
      journal_book_conf_proc = :journal_book_conf_proc, 
      pub_year = :pub_year, 
      last_updated = NOW() 
      WHERE publication_id = :publication_id'; 
    $s = $pdo->prepare($sql);
    $s->bindValue(':publication_id', $publication_id);
    $s->bindValue(':pub_title', $pub_title);
    $s->bindValue(':arxiv_id', $arxiv_id);
    $s->bindValue(':arxiv_url', $arxiv_url);
    $s->bindValue(':journal_name', $journal_name);
    $s->bindValue(':link_url', $link_url);
    $s->bindValue(':preprint_pub', $preprint_pub);
    $s->bindValue(':journal_book_conf_proc', $journal_book_conf_proc);
    $s->bindValue(':pub_year', $pub_year);
    $s->execute();
  }
  catch (PDOException $e)
  {
    $error = 'Error updating publications table. ' . $e->getMessage();
    include $path . '_includes/error.html.php';
    exit();
  }
