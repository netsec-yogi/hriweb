<?php 
  $path = getcwd() .  '/../'; 
  $pagetitle = 'How to reach HRI';

  include $path . 'includes/head-responsive.html.php'; 
?>
  <div class="container">
   <div id="content" class="row row-padding content group">
    <div class="main">
      
      <?php include 'how_to_reach.html.php'; ?>	      
     		
    </div><!-- end .main -->
    
   </div><!-- end .content -->
  </div><!--End of .container -->
  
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
  <script src="/js/jquery-1.8.3.min.js" type="text/javascript"></script>
  <script src="/js/responsiveTabs.min.js"></script>
  <script src="/js/hri.jquery.js"></script>
   
 </body>
</html>

