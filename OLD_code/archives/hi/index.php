<?php 
  $path = getcwd() .'/../../'; 
  $pagetitle = 'अभिलेखागार';  

  include_once '/usr/src/_includes/functions.inc.php';
  include_once '/usr/src/_includes/helpers.inc.php';
  include '/usr/src/_includes/magicquotes.inc.php';
  require '/usr/src/lib/htmlpurifier-4.6.0/library/HTMLPurifier.auto.php';

  include $path . 'includes/header-hi-new.html.php'; 

?>

<div class="container">
   <div id="content" class="row row-padding content group">
    <div class="main">

    <?php
      if (isset($_GET['tenders'])) 
      {
        include $path . 'tenders/hi/tenders-old.inc.php';
        }
      elseif (isset($_GET['news'])) 
      {
        include $path . 'news/hi/news_all-hi.inc.php';
        echo '<p class="more"><a href="/archives/hi/">&gt;&gt;back</a></p>';
        }
      else 
      {
        include 'archives.html.php'; 
        }

    ?>

    </div><!-- end .main -->
    
   </div><!-- end .content -->
  </div><!--End of .container -->
  
  <!-- <div class="container"> -->
   <footer class="group">
      <div class="foot">
        <?php include $path . 'includes/foot-nav-hi.html.php'; ?>
      </div> <!-- end .foot -->
      <div class="row row-padding foot-note">
      
        <div class="cols3"> 
         <?php 
          //include.php
          $file = __FILE__;
	  date_default_timezone_set('Asia/Kolkata');
          $lastmod = date("M d, Y @ h:ia", filemtime($file));
 //         echo "Last updated: " . $lastmod;
            echo "अंतिम अद्यतन: " . date('d-m-Y');
         ?>
        </div> <!--End of .cols3 -->  
   
        <?php include $path . 'includes/footer-hi.html.php'; ?> 
  <!-- </div> --><!--End of .container -->  
  <script src="/js/jquery-1.8.3.min.js" type="text/javascript"></script>
  <script src="/js/responsiveTabs.js"></script>
  <script src="/js/hri.jquery.js"></script>
   
 </body>
</html>

