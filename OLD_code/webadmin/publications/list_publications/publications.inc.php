<?php
  include '/usr/src/_includes/db.inc.php';
    try
    {
      $id  = $_POST['id'];
      //count the number of publications of the given author
      $sql = "SELECT COUNT(*), authors.author_id            
              FROM publications 
              LEFT OUTER JOIN 
                (SELECT pub_authors_link.`publication_id` AS id, pub_authors_link.author_hri AS author_id,
                   GROUP_CONCAT(CONCAT_WS(' ', last_name, first_name, middle_name) SEPARATOR ', ') AS author_names, 
                   `author_others` AS other_authors, `top5` AS Top5, mem_email.email AS author_email, 
                    mem_email.email2 AS author_email2
                  FROM pub_authors_link 
                  INNER JOIN people on people.id = pub_authors_link.author_hri 
                  INNER JOIN mem_email on mem_email.people_id = pub_authors_link.author_hri
                  GROUP BY pub_authors_link.author_hri, pub_authors_link.`publication_id`) AS authors 
               ON authors.id = publications.publication_id 
              WHERE authors.author_id = :id";
      $s = $pdo->prepare($sql); 
      $s->bindValue(':id', $GLOBALS['id']);
      $s->execute(); 
    }
    catch (PDOException $e) 
    {
      $error = 'Error fetching the number of publications of the given author.' . $e->getMessage();
      include 'error.html.php';
      exit();
    }
    $row = $s->fetchColumn();

    if ($row > 0)
    {
      //Build the list of authors of HRI as CSV
      /*try 
      {
        $sql = "SELECT publications.publication_id, authors.author_id
                FROM publications 
                LEFT OUTER JOIN 
                  (SELECT pub_authors_link.publication_id AS id, 
                    GROUP_CONCAT(DISTINCT pub_authors_link.author_hri) AS author_id 
                   FROM pub_authors_link
                   GROUP BY pub_authors_link.publication_id) AS authors
                  ON publications.`publication_id` = authors.id ";

        $s = $pdo->prepare($sql);
        $s->execute();
      }
      catch  (PDOException $e)
      {
        $error = 'Error fetching authors from HRI for this publication. ' . $e->getMessage;
        include $path . '_includes/error.html.php';
        exit();
      }
      foreach ($s as $row) 
      {
        $authors[] = array('author_id' => $row['author_id']);
      }
      foreach ($authors as $author) 
      {
        $authorid = implode(",", $author);
      }
      $authorid = preg_split("/[\s,]+/", $authorid); 
      foreach ($authorid as $key => $value) 
      {
        $id = html($_POST['id']);
        if ($id == $value) { $authorid = $value; }
      }
      echo 'Publications of Author going to be displayed: ';
      print_r($authorid);*/
      // exit();
      //display the list of publication
      try 
      {
        /*echo '<pre>';
        print_r($_POST['id']);
        echo '</pre>';*/
        $sql = "SELECT publications.publication_id, publications.pub_title, 
                  publications.arxiv_id, publications.arxiv_url,  publications.journal_name, 
                  publications.link_url, publications.preprint_pub, publications.pub_year, 
                  authors.author_selected, authors.author_id, authors.author_email, authors.author_email2,  
                  authors.author_names, authors.other_authors,  authors.Top5, authors.discipline_id            
                FROM publications 
                LEFT OUTER JOIN 
                  (SELECT pub_authors_link.publication_id AS id, pub_authors_link.author_hri AS author_selected, 
                    GROUP_CONCAT(DISTINCT pub_authors_link.author_hri) AS author_id, 
                    GROUP_CONCAT(CONCAT_WS(' ', people.last_name, people.first_name, people.middle_name) SEPARATOR ', ') AS author_names, 
                    author_others AS other_authors, top5 AS Top5, 
                    GROUP_CONCAT(DISTINCT mem_email.email) AS author_email, 
                    GROUP_CONCAT(DISTINCT mem_email.email2) AS author_email2, 
                    GROUP_CONCAT(DISTINCT pub_authors_link.discipline_id) AS discipline_id
                  FROM pub_authors_link 
                  INNER JOIN people on people.id = pub_authors_link.author_hri 
                  INNER JOIN mem_email on mem_email.people_id = pub_authors_link.author_hri
                   GROUP BY pub_authors_link.`author_hri`, pub_authors_link.`publication_id`) AS authors 
                ON authors.id = publications.publication_id 
                WHERE authors.author_selected = :id
                ORDER BY pub_year DESC"; 
        $s = $pdo->prepare($sql);
        $s->bindValue(':id', $_POST['id']);
        $s->execute();
        /*echo '<pre>';
        print_r($s);
        echo '</pre>';*/
      }
      catch (PDOException $e) 
      {
        $error = 'Error fetching list of publications of the given author.' . $e->getMessage();
        include $path . '_includes/error.html.php';
        exit();
      }

      //$row = $s->fetch();
      $publications = ''; 
      $success = '';
      foreach ($s as $row) 
      {
        $publications[] = array(
          'publication_id' => $row['publication_id'] , 
          'pub_title' => $row['pub_title'], 
          'arxiv_id' => $row['arxiv_id'], 
          'arxiv_url' => $row['arxiv_url'], 
          'journal_name' => $row['journal_name'], 
          'link_url' => $row['link_url'], 
          'preprint_pub' => $row['preprint_pub'], 
          'pub_year' => $row['pub_year'], 
          'author_id' => $row['author_id'], 
          'author_email' => $row['author_email'], 
          'author_email2' => $row['author_email2'], 
          'author_names' => $row['author_names'], 
          'other_authors' => $row['other_authors'], 
          'Top5' => $row['Top5']);
      }
      $msg = 'Following is the list of your publication(s):';
      include 'publications.html.php';
      exit();
    }

    else 
    {
      $msg = 'Kindly enter your publication using the link below.';
      $publications = '';
      include 'publications_new.html.php';
      exit();
    }
