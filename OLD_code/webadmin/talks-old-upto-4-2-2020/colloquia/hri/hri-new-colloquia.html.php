<?php 
  $pagetitle = 'Log In'; 
  include $path . 'includes/head-admin-responsive.html.php';
  // include $path . '_includes/helpers.inc.php';
?>
  <pre><?php print_r($_POST); ?></pre>
  <div class="container">
    <div id="content"  class="content row row-padding group">
    
      <div class="main">
        <h1><?php echo $pageTitle; ?></h1>
        <p><a href="?add">Add new </a></p>

        <div class="button button-block purple">
          <p>No events in this category at present; Clikc the link above to add one!</p>
        </div>
        
        <p><a href= "<?php $path . 'webadmin/' ?>">Return to CMS home</a></p>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->

  <?php include $path . 'includes/footer-cms.html.php'; ?>
  
  </body>
</html>
