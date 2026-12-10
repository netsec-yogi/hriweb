<?php
  $path = getcwd() . '/../' ;
  $pagetitle = 'HRI Telephone Directory';

  include_once '/usr/src/_includes/magicquotes.inc.php';
  require_once '/usr/src/_includes/access.inc.php';
  include_once '/usr/src/_includes/helpers.inc.php';
  include_once '/usr/src/_includes/functions.inc.php';
  require '/usr/src/lib/htmlpurifier-4.6.0/library/HTMLPurifier.auto.php';

  include $path . 'includes/head-responsive.html.php'; 
?>
<div class="container">
   <div id="content" class="row row-padding content group">
    <div class="main">
      <h1 class="people">HRI Telephone Directory</h1>
      <p class="purple-box"><strong>
	Email ids should be appended by "@ hri DOT res DOT in" and four digit intercom numbers mentioned below should be 
preceded by '+91- 532-227' if dialled from outside HRI.
      </strong></p>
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
 //           echo "Last updated: " . $lastmod;
              echo "Last updated: " . date('d-m-Y');

    	         ?>
        </div> <!--End of .cols3 -->  

   
	  <?php include $path . 'includes/footer.html.php'; ?> 
  <script src="/js/responsiveTabs.min.js"></script>
  <script src="/js/smk-accordion.js"></script>
  <script src="/js/hri.jquery.js"></script> 
   
 </body>
</html>

