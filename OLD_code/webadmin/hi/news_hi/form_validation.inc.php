<?php 
	if (isset($_POST))
	{
		$news_id = html(trim($_POST['news_id']));
		$news_title_hi = html(trim($_POST['news_title_hi']));
		$news_content_hi = html($_POST['news_content_hi']);
		$news_content2_hi = html(trim($_POST['news_content2_hi']));
		$url_hi = html(trim($_POST['url_hi']));

		if (!isset($news_title_hi) OR $news_title_hi == '')
    {
      $error = 'You must give a headline to the news item.
          Click &lsquo;back&rsquo; and try again.';
      include $path . '_includes/error.html.php';
      exit();
    }
	}
