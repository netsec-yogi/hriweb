<?php 
  $path = getcwd() . '/../';
  $pagetitle = 'List of Events (schools, meetings, workshops etc.) at HRI';

  include_once '/usr/src/_includes/helpers.inc.php';
  include_once  '/usr/src/_includes/functions.inc.php';
  include '/usr/src/_includes/magicquotes.inc.php';
  include '/usr/src/_includes/db.inc.php';

  // include $path . 'includes/head-profile.html.php'; 
  // changed on 28-1-2020 
  include $path . 'includes/header-new.html.php'; 
?>
  <div class="container">
   <div id="content" class="row row-padding content group">
    <div class="main">
      <h1 class="people">List of Events (schools, meetings, workshops etc.)</h1>
      
      <?php include 'events_all.html.php'; ?>      
     		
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

