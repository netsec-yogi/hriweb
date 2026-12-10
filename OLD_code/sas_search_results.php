<!Doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Harish-Chandra Research Institute, Prayagraj (Allahabad)</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow">
    <meta name="robots" content="noodp, noydir">

    <link rel="apple-touch-icon-precomposed" sizes="144x144" href="/apple-touch-icon-144x144-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="114x114" href="/apple-touch-icon-114x114-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="72x72" href="/apple-touch-icon-72x72-precomposed.png">
    <link rel="apple-touch-icon-precomposed" href="/apple-touch-icon-precomposed.png">
    <link rel="shortcut icon" href="favicon.ico">

    <link href="/css/retrofit.css" rel="stylesheet" type="text/css" media="screen" />
    <link href="/css/responsive-nav.css" rel="stylesheet" type="text/css" />

    <!--[if lt IE 9]>
      <script src="js/respond.min.js"></script>
    <![endif]-->

    <script src="/js/jquery-1.8.3.min.js" type="text/javascript"></script>


    <script type="text/javascript" src="/js/search/jquery-1.4.4.js"></script>
    <script type="text/javascript"
    src="/js/search/jquery.ui.core.js"></script>
    <script type="text/javascript" 
    src="/js/search/jquery.ui.widget.js"></script>
    <script type="text/javascript" 
    src="js/search/jquery.ui.autocomplete.js"></script>
    <script type="text/javascript" 
    src="js/search/jquery.ui.position.js"></script>
    <script src="js/search/auto.js"> </script>
    <script type="text/javascript" src="js/search/custom_result.js">

    </script>

    <link type="text/css" href="css/search/ui/jquery.ui.all.css" 
        rel="stylesheet" />

    <link href="css/search/custom_result.css" rel="stylesheet" type="text/css" />

  <script>

    settings = new Array();
    settings["searchServer"] = "http://goisas.nic.in";
    settings["textBoxId"] = "q";
    settings["callBackFunction"]="callBack";
    settings["count"] = "100";
    settings["site"] = "www.hri.res.in";  
  
    if(typeof loadSuggestionControls == 'function' && typeof loadResultControls == 'function')
    {
      loadSuggestionControls(settings);
      loadResultControls(settings);
    } 

    function modifySettings(key1)
    {
      if(document.getElementById('q').value != null)    
        settings[key1]=document.getElementById('q').value;      
      if(typeof loadResultControls == 'function')        
        loadResultControls(settings);
      else    
      {      
        if(document.getElementById("result_area") != undefined)        
          document.getElementById("result_area").innerHTML ="Files are not Loaded Properly";
                  }
    }

    function callBack()
    {
      settings["q"]=document.getElementById('q').value;
      loadResultControls(settings);
    }

    function fetchResult() 
    {
      var str = window.document.URL.toString(); 
      var q = str.indexOf("?q=") + 3;
      settings["q"]=str.slice(q);
      settings["count"] = "100";
      settings["site"] = "www.hri.res.in";
      loadResultControls(settings);
    }
  </script>

  </head>

  <body onload="fetchResult()">
   
   <div class="skipLink">
      <a href="#content">Skip to main content (Press enter)</a>
    </div>

  <!-- <div class="container"> -->
    <div class="wrap">

    <div class="topbanner">
      <!-- <div class="logo"></div> -->
      <!-- <div class="container"> -->
        <!--<div class="topnav">
          <nav>
            <ul>

              <li><a href="/tenders/">Tenders</a></li>
              <li><a href="http://www.hri.res.in/~rtihri/" title="Link will open in a new tab.">RTI</a></li>
              <li><a href="http://www.hri.res.in/~vigilanceinfo/vigilance-info.html">Vigilance</a></li>
              <li><a href=/tele-directory/">Telephone Directory</a></li>
            </ul>
          </nav>
        </div>--><!-- end .topnav -->

	<?php include $path . 'includes/topnav.html.php'; ?>	

        <!-- search form -->
        <!--<div class="search">
          <form action="sas_search_results.php">
            <label for="q">Search: </label>
            <input type="text" name="q" id="q" placeholder="search HRI site..." />
            <input class="search-btn" type="submit" value="" />
          </form>
        </div> --><!-- end .search -->
        <!-- </div> --> <!-- end .container -->
    </div><!-- end .topbanner -->
      <header>
        <div class="container">
          <div class="logo-hri">
            <a href="/">
              <img src="/images/headers/hri-en.png" alt="HRI">
            </a>
	    <span class="sub-header"><small>An Aided Institute of the <a target="_blank" href="http://dae.nic.in/">Department of Atomic Energy</a>, <a target="_blank" href="http://india.gov.in/">Government of India</a></small></span>
          </div>

          <div class="hindi-nav">
            <ul>
              <li><a href="/hi/                                                                                                                                                                                 
                <?php                                                                                                                                                                                       
                  //include $path . 'includes/get_current_url.inc.php';                                                                                                                                       
                  //echo $url . '/hi/';                                                                                                                                                                       
                ?>                                                                                                                                                                                          
                ">हिन्दी संस्करण</a></li>
            </ul>
          </div>
      </div> <!-- end .container -->
      </header>
    </div><!--End .wrap-->

   

      <?php include 'includes/nav-responsive.html.php'; ?> 
    <div class="container">   
      <div id="content" class="row row-padding content group">
        <div class="main">

          <input type="text" id="q" name="q" size="30" value="">
          <input type="button" value="Search" onclick="modifySettings('q');" >

          <div id="result_area"></div>
          
        </div><!--End of .main --> 
      </div><!--End of .content --> 
    </div><!--End of .container --> 

    <!--<div class="container">-->
     <footer class="group">
      <div class="foot">
        <?php include 'includes/foot-nav.html.php'; ?>
      </div> <!-- end .foot -->
      <div class="row row-padding foot-note">
        <!-- <div class="feature">
          <div class="feature-col">  -->
          <div class="cols3">
	         <?php 
		          //include.php
            $file = __FILE__;
	    date_default_timezone_set('Asia/Kolkata');
            $lastmod = date("M d, Y @ h:ia", filemtime($file));
            echo "Last updated: " . $lastmod;
		         ?>
        </div> <!--End of .cols3 -->  

   
	    <?php include 'includes/footer.html.php'; ?> 
    <!--</div>--><!--End of .container -->  
    <!--<script>
      var navigation = responsiveNav("#nav");
    </script> -->
  </body>
