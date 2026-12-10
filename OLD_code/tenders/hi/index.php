<?php 
  $path = getcwd() . '/../../'; 
  $pagetitle = 'एचआरआई के वर्तमान निविदाएं';

  include_once '/usr/src/_includes/magicquotes.inc.php';
  include_once '/usr/src/_includes/functions.inc.php';
  include_once '/usr/src/_includes/helpers.inc.php';
  require '/usr/src/lib/htmlpurifier-4.6.0/library/HTMLPurifier.auto.php';

  include $path . 'includes/header-hi-new.html.php'; 
?>
  <div class="container">
   <div id="content" class="row row-padding content group">
    <div class="main">
      
      <?php include 'tenders.html.php'; ?>	      
     		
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
	    include 'last_updated.inc.php';            
       //     echo "अंतिम अद्यतन:  " . $lastmod;
// echo "Last updated: " . date('d-m-Y');^M
          echo "\xe0\xa4\x85\xe0\xa4\x82\xe0\xa4\xa4\xe0\xa4\xbf\xe0\xa4\xae \xe0\xa4\x85\xe0\xa4\xa6\xe0\xa5\x8d\xe0\xa4\xaf\xe0\xa4\xa4\xe0\xa4\xa8: " . date('d-m-Y');
           ?>
       </div> <!--End of .cols3 -->

      <?php include $path . 'includes/footer-hi.html.php'; ?>

     <script src="/js/responsive-nav.js" type="text/javascript"></script>
     <script src="/js/responsiveTabs.min.js"></script>
     <script src="/js/keyboard-focus.jquery.js" type="text/javascript"></script>   
 
 </body>
</html>

