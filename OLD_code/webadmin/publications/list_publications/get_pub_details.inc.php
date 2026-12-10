<?php  
	try 
    {
      $s = get_pub($publication_id);
    }
    catch (PDOException $e) 
    {
      $error = 'Error fetching complete information of the selected publication. ' . $e->getMessage();
      include $path . '_includes/error.html.php';
      exit();
    }

    $row = $s->fetch();

    $pageTitle = 'Edit Publication';
    $action = 'editform';

    $pub_title = $row['pub_title'];
    $arxiv_id = $row['arxiv_id'];
    $arxiv_url = $row['arxiv_url'];
    $journal_name = $row['journal_name'];
    $link_url = $row['link_url'];
    $preprint_pub = $row['preprint_pub'];
    $journal_book_conf_proc = $row['journal_book_conf_proc'];
    $pub_year = $row['pub_year'];
    $discipline_id = $row['discipline_id'];
    $author_id = $row['author_id'];
    $author_email = $row['author_email'];
    $author_email2 = $row['author_email2'];
    $author_names = $row['author_names'];
    $other_authors = $row['other_authors'];
    $Top5 = $row['Top5'];
    $author_belong_hri = $row['author_belong_hri'];
    $publication_id = $row['publication_id'];
