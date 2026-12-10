<?php 
  //form validation
  if (isset ($_POST)) 
  {
    //publication title
    if (!isset($_POST['pub_title']) or trim($_POST['pub_title']) == '') 
    { 
      echo 'Title of the publication should NOT be left blank. Click &lsquo;back&rsquo; and try again.';
      include $path . '_includes/error.html.php';
      exit();
    }
    else 
    {
      $pub_title = html(trim($_POST['pub_title']));
    }

    $publication_id 				= html(trim($_POST['publication_id'])); 
    $id             				= html(trim($_POST['id'])); 
    $pub_year						    = html(trim($_POST['pub_year']));
    $preprint_pub	          = html(trim($_POST['preprint_pub']));
    $journal_book_conf_proc	=	html(trim($_POST['journal_book_conf_proc']));
    $author_others          = html(trim($_POST['author_others'])); 
    $author_belong_hri      = html(trim($_POST['author_belong_hri']));

    if (isset($_POST['arxiv_id']) && $_POST['arxiv_id'] != '') 
    {
	  $arxiv_id	= html(trim($_POST['arxiv_id']));
    } 
    else { $arxiv_id = ''; }

    if (isset($_POST['arxiv_url']) && $_POST['arxiv_url'] != '') 
    {
	  $arxiv_url	= html(trim($_POST['arxiv_url']));
    } 
    else { $arxiv_url = ''; }

    if (isset($_POST['journal_name']) && $_POST['journal_name'] != '') 
    {
    	$journal_name	= html(trim($_POST['journal_name']));
    } 
    else { $journal_name = ''; }
    		
    if (isset($_POST['link_url']) && $_POST['link_url'] != '') 
    {
    	$link_url = html(trim($_POST['link_url']));
    } 
    else { $link_url = ''; }    

    if ($_POST['Top5'] != '') { $Top5 = html(trim($_POST['Top5'])); }

    //check at least one of the authors of HRI
    if ($_POST['author_hri'] != '') 
    {
      $author_hri = $_POST['author_hri'];
    }

    if ($author_hri = '' && $_POST['author_belong_hri'] != 'yes') 
    {
      echo "Minimum one of the authors of the publication must be from HRI. 
            Please select your name from 'Collaborators from HRI' and you can click 'No', 
            in case, your affiliation does not read HRI in this publication.
              Click &lsquo;back&rsquo; and try again.";
      include $path . '_includes/error.html.php';
      exit();
    }

    if (!isset($_POST['author_hri']) || $_POST['author_hri'] == '') 
    {
	echo "Minimum one of the authors of the publication must be from HRI. 
		Please select your name from 'Collaborators from HRI' and 
		you can click 'No', in case, your affiliation does not read HRI in this publication. 
		Click &lsquo;back&rsquo; and try again.";
        include $path . '_includes/error.html.php';
        exit();
    }
    else { $author_hri = $_POST['author_hri']; }

    if (!isset($_POST['discipline']) || $_POST['discipline'] == '') 
    {
	$error = 'Choose the discipline/department. Click &lsquo;back&rsquo; and try again.';
      	include $path . '_includes/error.html.php';
      	exit();
    }
    else { $discipline_id = $_POST['discipline']; }

		
    //check whether the year of publication is left blank
    if (isset($_POST['pub_year']) and trim($_POST['pub_year']) != '') 
    {
      $pub_year = html(trim($_POST['pub_year']));
    }
    else
    {
      $error = 'Mention the year of publication.';
      include $path . '_includes/error.html.php';
      exit();
    } 

  }

