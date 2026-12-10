<!Doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta content="Harish-Chandra Research Institute (HRI), Prayagraj (Allahabad)" name="description">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Harish-Chandra Research Institute, Prayagraj (Allahabad)</title>
    <meta name="robots" content="index, follow">
    <meta name="robots" content="noodp, noydir">

    <link rel="apple-touch-icon-precomposed" sizes="144x144" href="apple-touch-icon-144x144-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="114x114" href="apple-touch-icon-114x114-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="72x72" href="apple-touch-icon-72x72-precomposed.png">
    <link rel="apple-touch-icon-precomposed" href="apple-touch-icon-precomposed.png">
    <link rel="shortcut icon" href="favicon.ico" />

    <link href="/css/retrofit.css" rel="stylesheet" type="text/css" media="screen" />
    <link href="/css/style-members.css" rel="stylesheet" type="text/css" media="screen" />
    <link href="/css/responsive-nav.css" rel="stylesheet" type="text/css" />
    <link href="/css/responsive-tabs.css" rel="stylesheet" type="text/css" />


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- If you want to customize display (for search results), copy below css on your server and modify it -->
    <link href="/css/search/custom_result.css" rel="stylesheet" type="text/css">
  
    <!--[if lt IE 9]>
      <script src="js/respond.min.js"></script>
    <![endif]-->

    <!-- for search form-->
    <script type="text/javascript" src="/js/search/jquery-1.4.4.js"></script>
    <script src="/js/jquery-1.10.0.min.js" type="text/javascript"></script>
    <script src="/js/jquery-ui-1.10.4.custom.min.js" type="text/javascript"></script>
    <script type="text/javascript" src="/js/search/jquery.ui.core.js"></script>
    <script type="text/javascript" src="/js/search/custom_result.js"></script>
    <script type="text/javascript" src="/js/search/jquery.ui.widget.js"></script>
    <script type="text/javascript" src="/js/search/jquery.ui.autocomplete.js"></script>
    <script type="text/javascript" src="/js/search/jquery.ui.position.js"></script>
    <!--<script src="http://search.nic.in/content/scripts/javaScripts/auto.js"> </script>-->

    <link type="text/css" href="/css/search/ui/jquery.ui.all.css" 
    rel="stylesheet">
    

    <script>
      settings = new Array();
      settings["searchServer"] = "http://goisas.nic.in";
      settings["textBoxId"] = "q";
      settings["callBackFunction"]="callBack";
      // loadSuggestionControls(settings);
      function callBack()
      {
        settings["q"]=document.getElementById('q').value;
        settings["count"] = "10";
        settings["site"] = "www.hri.res.in"; 
        loadResultControls(settings);
      }
      settings = new Array();
      settings["searchServer"] = "http://goisas.nic.in";
      settings["textBoxId"] = "q";
      settings["q"]="";
      settings["site"] = "www.hri.res.in"; 
      loadResultControls(settings);
    </script>

    <script src="/js/responsiveslides.min.js"></script>

  </head>
  <body>
    <div class="skipLink">
      <a href="#content">Skip to main content (Press enter)</a>
    </div>

    <div class="wrap">
      
    <div class="topbanner">
      
      <?php include $path . 'includes/topnav.html.php'; ?>
       
        <!-- search form -->
<!--- search disabled on 6-5-2021 - Sanjai
        <div class="search">
          <form action="sas_search_results.php">
            <label for="q">Search: </label>
            <input type="text" name="q" id="q" placeholder="search HRI site..." />
            <input class="search-btn" type="submit" value="" />
          </form>
        </div> --->   <!-- end .search -->

        <!-- </div> --> <!-- end .container -->
    </div><!-- end .topbanner -->     
      <header>
        <div class="container">
          <div class="logo-hri">
             <a href="/">
               <img src="/images/headers/hri-en.png" alt="HRI">
            </a>
            <span class="sub-header"><small> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;An Aided Institute of the <a target="_blank" href="http://dae.gov.in/">Department of Atomic Energy</a>, <a target="_blank" href="http://india.gov.in/">Government of India</a></small></span>
          </div>
  
         <!--- remove the following div till the END to remove the AKAM logo from the page ---> 
          <div class="hindi-nav">
            <!--- <ul>
              <li><a href="
                <?php 
                 // include $path . 'includes/get_current_url.inc.php';
                //   echo $url . 'hi/';
                ?>
                ">हिन्दी संस्करण</a></li>
            </ul> --->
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


    
