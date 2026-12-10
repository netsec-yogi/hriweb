<?php 
  $path = getcwd() . '/../'; 
  $pagetitle = 'Opportunities';

  include $path . 'includes/head-responsive.html.php'; 
?>
<div class="container">
   <div id="content" class="content group">
    <div class="main">
      
      <?php include 'advertisements.html.php'; ?>	      
     		
    </div><!-- end .main -->
    
   </div><!-- end .content -->
  </div><!--End of .container -->
  
  <!-- <div class="container"> -->
   <footer class="group">
      <div class="foot">
        <?php include $path . 'includes/foot-nav.html.php'; ?>
      <div class="feature">
        <div class="feature-col"> 
         <?php 
          //include.php
          $file = __FILE__;
	  date_default_timezone_set('Asia/Kolkata');
          $lastmod = date("M d, Y @ h:ia", filemtime($file));
          echo "Last updated: " . $lastmod;
         ?>
        </div>
   
        <?php include $path . 'includes/footer.html.php'; ?> 
  <!-- </div> --><!--End of .container -->  
  <script src="/js/jquery-1.8.3.min.js" type="text/javascript"></script>
  <script src="/js/responsiveTabs.min.js"></script>
  <script src="/js/hri.jquery.js"></script>
   
 </body>
</html>

