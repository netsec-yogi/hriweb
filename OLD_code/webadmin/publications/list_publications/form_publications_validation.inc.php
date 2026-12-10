<?php 
	//form validation
    if (isset($_POST))
	{
        //publication title
        if (isset($_POST['pub_title'])) 
        { 
            $pub_title = html(trim($_POST['pub_title'])); 
            if ($pub_title == '') 
            { 
              echo 'Title of the publication should NOT be left blank. Click &lsquo;back&rsquo; and try again.';
              include $path . '_includes/error.html.php';
              exit();
            } 
        }

        $id             				= html(trim($_POST['id'])); 
        $publication_id      			= html(trim($_POST['publication_id'])); 
        $pub_year						= html(trim($_POST['pub_year'])); 
        $preprint_pub					= html(trim($_POST['preprint_pub']));
        $journal_book_conf_proc	=	html(trim($_POST['journal_book_conf_proc']));

        if (isset($_POST['arxiv_id'])) 
        {
        	$arxiv_id	= html(trim($_POST['arxiv_id'])); 
        } 

        if (isset($_POST['arxiv_url'])) 
        {
        	$arxiv_url	= html(trim($_POST['arxiv_url']));
        } 

        if (isset($_POST['journal_name']) && $_POST['journal_name'] != '') 
        {
        	$journal_name	= html(trim($_POST['journal_name']));
        } 
        else { $journal_name == ''; }
    		
		if (isset($_POST['link_url']) || $_POST['link_url'] != '') 
        {
        	$link_url = html(trim($_POST['link_url']));
        } 
        else { $link_url == ''; }    
    
    		
    		//check whether the year of publication is left blank
        
        if ($pub_year == '')
        {
          $error = 'Mention the year of publication.';
          include $path . '_includes/error.html.php';
          exit();
        } 
  }

