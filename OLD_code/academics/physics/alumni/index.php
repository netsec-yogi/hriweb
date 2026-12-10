<?php 
  $path = getcwd() . '/../../../';
  include '/usr/src/_includes/db.inc.php';
  include_once '/usr/src/_includes/helpers.inc.php';
  include_once '/usr/src/_includes/functions.inc.php';

  $pagetitle = 'Physics: List of Alumni and Past Members';

  // include $path . 'includes/head-profile.html.php'; 
  // changed to header-new on 24-1-2020 - Sanjai 
  include $path . 'includes/header-new.html.php'; 
?>
  <div class="container">
   <div id="content" class="row row-padding content group">
    <div class="main">
      <?php 
        include 'alumni.html.php'; ?>    
     		
    </div><!-- end .main -->
    
   </div><!-- end .content -->
  </div><!--End of .container -->
  
  <!-- <div class="container"> -->
   <footer class="group">
      <div class="foot">
        <?php include $path . 'includes/foot-nav.html.php'; ?>
      </div> <!-- end .foot -->
      <div class="row row-padding foot-note">
      
        <div class="cols3"> 
         <?php 
          //include.php
          $file = __FILE__;
	  date_default_timezone_set('Asia/Kolkata');
          $lastmod = date("M d, Y @ h:ia", filemtime($file));
 //         echo "Last updated: " . $lastmod;
          echo "Last updated: " . date('d-m-Y');
         ?>
        </div> <!--End of .cols3 -->  
   
        <?php include $path . 'includes/footer.html.php'; ?> 
  <!-- </div> --><!--End of .container -->  
  <script src="/js/jquery-1.8.3.min.js" type="text/javascript"></script>
  <script src="/js/responsiveTabs.min.js"></script>
  <script src="/js/hri.jquery.js"></script>
   
 </body>
</html>

