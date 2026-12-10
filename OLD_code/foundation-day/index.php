<?php 
  $path = getcwd() . '/../';
  //$path = '/var/www/htdocs/';
  $pagetitle = 'HRI Foundation Day Lectures';

  include $path . 'includes/head-profile.html.php'; 
?>
<div class="container">   
   <div id="content" class="row row-padding content group">
    <div class="main">
     
    <h1 class="people">HRI Foundation Day Lectures</h1>
    <?php include 'foundation-day.inc.php'; ?>	   
     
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
          include $path . 'talks/last_updated.inc.php';
          // $lastmod = date("M d, Y @ h:ia", filemtime($file));
          echo "Last updated: " . $lastmod;
         ?>
        </div> <!-- end .cols3 -->
   
        <?php include $path . 'includes/footer.html.php'; ?> 
  <script src="/js/jquery-1.8.3.min.js" type="text/javascript"></script>
  <script src="/js/responsiveTabs.js"></script>
  <script src="/js/hri.jquery.js">
   
 </body>
</html>

