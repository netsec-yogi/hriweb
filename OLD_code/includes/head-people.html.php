<?php 
  header( 'Expires: Sat, 26 Jul 1997 05:00:00 GMT' ); 
  header( 'Last-Modified: ' . gmdate( 'D, d M Y H:i:s' ) . ' GMT' ); 
  header( 'Cache-Control: no-store, no-cache, must-revalidate' ); 
  header( 'Cache-Control: post-check=0, pre-check=0', false ); 
  header( 'Pragma: no-cache' ); 
  header('X-Frame-Options: SAMEORIGIN');

  ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title><?php echo $pagetitle; ?></title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow">
    <meta name="robots" content="noodp, noydir">

    <link rel="apple-touch-icon-precomposed" sizes="144x144" href="/apple-touch-icon-144x144-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="114x114" href="/apple-touch-icon-114x114-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="72x72" href="/apple-touch-icon-72x72-precomposed.png">
    <link rel="apple-touch-icon-precomposed" href="/apple-touch-icon-precomposed.png">
    <link rel="shortcut icon" href="/favicon.ico">

    <link href="/css/normalize.css" rel="stylesheet" type="text/css" />
    <link href="/css/retrofit.css" rel="stylesheet" type="text/css" media="screen" />
    <link href="/css/responsive-nav.css" rel="stylesheet" type="text/css" />
    <link href="/css/responsive-tabs.css" rel="stylesheet" type="text/css" />
    <link href="/css/style-members.css" rel="stylesheet" type="text/css" media="screen" /> 
    <link href="/css/members_profile_responsive.css" rel="stylesheet" type="text/css" />

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
   
    <!--[if lt IE 9]>
      <script src="/js/respond.min.js"></script>
    <![endif]-->
    <script src="/js/jquery-1.10.0.min.js" type="text/javascript"></script>
    <script src="/js/jquery-ui-1.10.4.custom.min.js" type="text/javascript"></script>
    <script src="/js/responsiveslides.min.js"></script>
      
  </head>
  
  <body>
   <div class="skipLink">
      <a href="#content">Skip to main content (Press enter)</a>
    </div> 

    <div class="wrap">
      
    <div class="topbanner">
      <!-- <div class="logo"></div> -->
      <!-- <div class="container"> -->
      
      <?php include $path . 'includes/topnav-people.html.php'; ?>
       
        <!-- search form 
        <div class="search">
          <form action="/sas_search_results.php">
            <label for="q">Search: </label>
            <input type="text" name="q" id="q" placeholder="search HRI site..." />
            <input class="search-btn" type="submit" value="" />
          </form>
        </div>  end .search -->
        <!-- </div> --> <!-- end .container -->
    </div><!-- end .topbanner -->     
      <header>
        <div class="container">
          <div class="logo-hri">
            <a href="/">
              <img src="/images/headers/hri-en.png" alt="HRI">
            </a>
            <span class="sub-header"><small> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;An Aided Institute of the <a target="_blank" href="http://dae.nic.in/">Department of Atomic Energy</a>, <a target="_blank" href="http://india.gov.in/">Government of India</a></small></span>
          </div>
          
	 <!---  <div class="hindi-nav">
            <ul>
              <li><a href="
                <?php 
              //    include $path . 'includes/get_current_url.inc.php';
		  //to trim the last portion of the url if its repeated twice
              //    $dir_names = preg_split("/\//", $url);

               //   $files = array_slice($dir_names, -2);

                //  if ($files[0] === $files[1])
               //   {
                //    $url_trim = str_replace("{$files[0]}/{$files[1]}", $files[0], $url);
                //    $url = $url_trim;
                  
                //    echo $url . '/hi/'; 
		    
                //  } 
               //   else 
               //   {
              //      $url = getCurrentUrl();
              //      echo $url . '/hi/';
              //    }                  
             //   ?>
                ">हिन्दी संस्करण</a></li>
            </ul>
          </div> ---> 

<!--- remove the following div till the END to remove the AKAM logo from the page ---> 
          <div class="hindi-nav">
<br>
<br>
           <a href="http://www.hri.res.in/~akam/AKAM_Final.pdf">
               <img src="/images/headers/akam.png" alt="HRI">
            </a>
          </div> <!--- END --->

      </div> <!-- end .container -->
      </header>
    </div><!--End .wrap-->
    
     <?php include $path . 'includes/nav-responsive.html.php'; ?> 
