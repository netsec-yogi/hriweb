<?php 
  
  require '/usr/src/lib/htmlpurifier-4.6.0/library/HTMLPurifier.auto.php';
  include_once '/usr/src/_includes/helpers.inc.php';
  include_once '/usr/src/_includes/functions.inc.php';
  include '/usr/src/_includes/magicquotes.inc.php';
  include '/usr/src/_includes/db.inc.php';


  $path = getcwd() . '/../'; 
  $pagetitle = 'HRI Harish-Chandra Lectures';

  include $path . 'includes/head-profile.html.php'; 
?>
<div class="container">
   <div id="content" class="row row-padding content group">
    <div class="main">
     
     <?php include 'harish-chandra.inc.php'; ?>	   
     
    </div><!-- end .main -->
    
   </div><!-- end .content -->
  </div><!--End of .container -->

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
	    include $path . 'talks/last_updated.inc.php';
 //           echo "Last updated: " . $lastmod;
             echo "Last updated: " . date('d-m-Y');
    	         ?>
        </div> <!--End of .cols3 -->  

   
	  <?php include $path . 'includes/footer.html.php'; ?> 

	<script src="/js/jquery-1.8.3.min.js" type="text/javascript"></script>
	<script src="/js/responsiveTabs.min.js"></script>
  	<script src="/js/hri.jquery.js"></script>
   
 </body>
</html>

