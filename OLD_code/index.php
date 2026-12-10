<?php
  
  header( 'Expires: Sat, 26 Jul 1997 05:00:00 GMT' ); 
  header( 'Last-Modified: ' . gmdate( 'D, d M Y H:i:s' ) . ' GMT' ); 
  header( 'Cache-Control: no-store, no-cache, must-revalidate' ); 
  header( 'Cache-Control: post-check=0, pre-check=0', false ); 
  header( 'Pragma: no-cache' ); 
  header('X-Frame-Options: SAMEORIGIN');

  $path = getcwd() . '/'; 

  require '/usr/src/lib/htmlpurifier-4.6.0/library/HTMLPurifier.auto.php';
  include_once '/usr/src/_includes/helpers.inc.php'; 
  include_once '/usr/src/_includes/functions.inc.php';
  include '/usr/src/_includes/magicquotes.inc.php';
  include '/usr/src/_includes/db.inc.php';
?>
  <?php 
    include $path . 'includes/header-new.html.php'; ?>
  <div class="container">
  <?php
    include 'includes/slideshow-responsive.html.php';
  ?>
  
  <!-- <div class="container"> -->
    <div id="content" class="row row-padding content group">
      <?php 
        include 'main.html.php';
      ?> 
    </div> <!-- end #content .content .group .row .row-padding --> 
  </div> <!-- end .container -->
  
    <footer class="group">
      <div class="foot">
        <?php include 'includes/foot-nav.html.php'; ?>
      </div> <!-- end .foot -->
      <div class="row row-padding foot-note">
            <div class="cols3">
    	     <?php 
    	      //include.php
            $file = __FILE__;
	    date_default_timezone_set('Asia/Kolkata');
            //include 'activities/last_updated.inc.php';
            echo "Last updated: " . date('d-m-Y'); 
    	     ?>
        </div> <!--End of .cols3 -->  

   
    	  <?php include 'includes/footer.html.php'; ?> 

  
  <script src="/js/responsive-nav.js" type="text/javascript"></script>
  <script src="/js/responsiveTabs.min.js"></script>
  <script>
    var navigation = responsiveNav("#nav");
  </script> 
  <script src="js/hri.jquery.js" type="text/javascript"></script>
  <script>

    var navigation = responsiveNav("#nav");

    $(function() {
      $(".rslides").responsiveSlides();
    }); 
    
    $(function() {
      $( document ).tooltip({
        track: true
      });
    });
  </script>
 </body>
</html>

