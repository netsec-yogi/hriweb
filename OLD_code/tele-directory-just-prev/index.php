<?php
  $path = getcwd() . '/../' ;
  $pagetitle = 'HRI Telephone Directory';

  include $path . 'includes/head-responsive.html.php'; 
?>
<div class="container">
   <div id="content" class="row row-padding content group">
    <div class="main">
      <h1 class="people">HRI Telephone Directory</h1>
      <!-- <div id="accordion"> -->
        <?php include 'tele_directory.inc.php'; ?>	   
      <!-- </div> --><!-- end .accordion -->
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
            $lastmod = date("M d, Y @ h:ia", filemtime($file));
            echo "Last updated: " . $lastmod;
    	         ?>
        </div> <!--End of .cols3 -->  

   
	  <?php include $path . 'includes/footer.html.php'; ?> 
  <script src="/js/responsiveTabs.min.js"></script>
  <script src="/js/smk-accordion.js"></script>
  <script src="/js/hri.jquery.js"></script> 
   
 </body>
</html>

