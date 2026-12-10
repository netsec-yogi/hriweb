<?php  
   $path = getcwd() . '/../../../'; 
   $pagetitle = 'Physics activities at HRI';

   include_once '/usr/src/_includes/helpers.inc.php';
   include_once '/usr/src/_includes/functions.inc.php';
   include '/usr/src/_includes/db.inc.php';

   include $path . 'includes/head-responsive.html.php'; 
?>
<div class="container">
   <div id="content" class="row row-padding content group">
    <div class="main">

      <h1 class="people">Activities in Physics</h1>
 	    
      <?php include 'activities.html.php'; ?>	   
        		
    </div><!-- end .main -->
    
   </div><!-- end .content -->
  </div><!--End of .container -->

  <!--<div class="container">-->
    <footer class="group">
      <div class="foot">
        <?php include $path . 'includes/foot-nav.html.php'; ?>
      </div> <!-- end .foot -->
      <div class="row row-padding foot-note">
        <!-- <div class="feature">
          <div class="feature-col">  -->
          <div class="cols3">
    	  <?php 
    	    //include.php
            $file = __FILE__;
	    date_default_timezone_set('Asia/Kolkata');
            include $path . 'activities/last_updated.inc.php';
   //           echo "Last updated: " . $lastmod;
             echo "Last updated: " . date('d-m-Y');
    	         ?>
        </div> <!--End of .cols3 -->  

   
	  <?php include $path . 'includes/footer.html.php'; ?> 
	<script src="/js/responsive-nav.js" type="text/javascript"></script>
	<script src="/js/responsiveTabs.min.js"></script>
	<script src="/js/keyboard-focus.jquery.js" type="text/javascript"></script>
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

