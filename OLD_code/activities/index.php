<?php 
  $path = getcwd() . '/../'; 
  $pagetitle = 'Activities at HRI';
  
  include_once '/usr/src/_includes/helpers.inc.php';
  include_once '/usr/src/_includes/functions.inc.php';
  include '/usr/src/_includes/db.inc.php';

  include $path . 'includes/head-responsive.html.php'; 
?>
  <div class="container">
   <div id="content" class="content group">
    <div class="main">
      
      <?php include 'activities.html.php'; ?>	      
     		
    </div><!-- end .main -->
    
   </div><!-- end .content -->
  </div><!--End of .container -->
  
  <!-- <div class="container"> -->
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
	    include 'last_updated.inc.php';
            echo "Last updated: " . $lastmod;
           ?>
        </div> <!--End of .cols3 -->  

   
        <?php include $path . 'includes/footer.html.php'; ?> 
  <!-- </div> --><!--End of .container -->  
  <script src="/js/jquery-1.8.3.min.js" type="text/javascript"></script>
  <script src="/js/responsiveTabs.js"></script>
  <script src="/js/hri.jquery.js"></script>
   
 </body>
</html>

