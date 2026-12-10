<?php 
	// The basic SELECT statement
  $select = 'SELECT news_id, news_title, `news_title_hi`, `news_content`, `news_content_hi`,  `news_content2`, `news_content2_hi`, 
              `url`, `url_hi`,`news_date`, `news_reg_date`, `current_archive`, `awards_other`, last_updated  ';
  $from   = ' FROM news';
  $where  = ' WHERE TRUE';

  $placeholders = array();

  if ($_GET['text'] != '') // Some search text was specified
  {
    $where .= " AND news_title LIKE :news_title";
    $placeholders[':news_title'] = '%' . $_GET['text'] . '%';
  }

  if ($_GET['text'] != '') // Some search text was specified
  {
    $where .= " OR news_content LIKE :news_content";
    $placeholders[':news_content'] = '%' . $_GET['text'] . '%';
  }

  if ($_GET['text'] != '') // Some search text was specified
  {
    $where .= " OR news_content2 LIKE :news_content2";
    $placeholders[':news_content2'] = '%' . $_GET['text'] . '%';
  }

  try
  {
    $sql = $select . $from . $where . ' ORDER BY news_date DESC';
    $s = $pdo->prepare($sql);
    $s->execute($placeholders);
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching news (to display).';
    include $path . '_includes/error.html.php';
    exit();
  }

  foreach ($s as $row)
  {
    $news[] = array(
      'news_id' => $row['news_id'], 
      'news_title' => $row['news_title'],
      'news_content' => $row['news_content'],
      'news_content2' => $row['news_content2'],
      'url' => $row['url'],
      'news_title_hi' => $row['news_title_hi'], 
      'news_content_hi' => $row['news_content_hi'],
      'news_content2_hi' => $row['news_content2_hi'],
      'url_hi' => $row['url_hi'], 
      'news_date' => $row['news_date'], 
      'news_reg_date' => $row['news_reg_date'], 
      'current_archive' => $row['current_archive'], 
      'awards_other' => $row['awards_other'], 
      'last_updated' => $row['last_updated']);
  } 

