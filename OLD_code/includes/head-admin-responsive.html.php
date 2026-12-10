<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8" />
		<title><?php echo $pagetitle; ?></title>

		<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="robots" content="noodp, noydir">

    <link rel="apple-touch-icon-precomposed" sizes="144x144" href="/images/icons/apple-touch-icon-144x144-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="114x114" href="/images/icons/apple-touch-icon-114x114-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="72x72" href="/images/icons/apple-touch-icon-72x72-precomposed.png">
    <link rel="apple-touch-icon-precomposed" href="/images/icons/apple-touch-icon-precomposed.png">
    <link rel="shortcut icon" href="/images/icons/favicon.ico">

    <link href="/css/normalize.css" rel="stylesheet" type="text/css" />
    <link href="/css/retrofit.css" rel="stylesheet" type="text/css" media="screen" />
    <link href="/css/responsive-nav.css" rel="stylesheet" type="text/css" />
    <link href="/css/responsive-tabs.css" rel="stylesheet" type="text/css" />
    <link href="/css/style-members.css" rel="stylesheet" type="text/css" />
    <link href="/css/smk-accordion.css" rel="stylesheet" type="text/css" />
    <link href="/css/members_profile_responsive.css" rel="stylesheet" type="text/css" />
    <!--<link href="/css/ui-lightness/jquery-ui-1.10.4.custom.min.css" rel="stylesheet" type="text/css" />-->

	<!-- styling multiple select -->
	<link rel="stylesheet" href="/css/chosen.min.css" />

		<script src="/js/jquery-1.10.0.min.js" type="text/javascript"></script>
    <!-- to facilitate multiple select -->
    <script src="/js/plugins/chosen/chosen.jquery.min.js" type="text/javascript"></script>
    <script src="/webadmin/ckeditor2/ckeditor.js"></script>

		<!--[if lt IE 9]>
      <script src="/js/respond.min.js"></script>
    <![endif]-->
	</head>
	<body>
		 <div class="wrap">
      
	    <div class="topbanner">
	        <?php include $path . 'includes/topnav.html.php'; ?>
	        <!-- <div id="popup-box" class="popup-info">
	          <?php //include 'webadmin/login.html.inc.php'; ?>
	        </div> -->
	        <!-- search form -->
	        <div class="search">
	          <form action="sas_search_results.html.php">
	            <label for="q">Search: </label>
	            <input type="text" name="q" id="q" placeholder="search HRI site..." />
	            <input class="search-btn" type="submit" value="" />
	          </form>
	        </div> <!-- end .search -->
	    </div><!-- end .topbanner -->     
			<header>
	        <div class="container">
	          <div class="logo-hri">
	            <a href="/">
	              <img src="/images/headers/hri-en.png" alt="HRI" />
	            </a>
	            <span class="sub-header"><small>An Aided Institute of the <a target="_blank" href="http://dae.nic.in/">Department of Atomic Energy</a>, <a target="_blank" href="http://india.gov.in/">Government of India</a></small></span>
	          </div>
	         
	          <div class="hindi-nav">
	            <ul>
	              <li><a href="/hi/">हिन्दी संस्करण</a></li>
	            </ul>
	          </div>
	      </div> <!-- end .container -->
      </header>
    </div><!--End .wrap-->
    
     <?php include $path . 'includes/nav-responsive.html.php'; ?> 
