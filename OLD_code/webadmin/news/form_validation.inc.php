<?php 
	if (isset($_POST)) 
	{
		$news_id 					= html(trim($_POST['news_id']));
		$news_title 			= html(trim($_POST['news_title']));
    $news_content 		= html(trim($_POST['news_content']));
    $news_content2 		= html(trim($_POST['news_content2']));
    $url 							= html(trim($_POST['url']));
    $news_date 				= html(trim($_POST['news_date']));
    $awards_other 		= html(trim($_POST['awards_other']));

		if ($news_title == '')
    {
      $error = 'You must give a headline to the news item.
          Click &lsquo;back&rsquo; and try again.';
      include 'error.html.php';
      exit();
    }
	}