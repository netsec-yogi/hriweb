<?php 
  $pagetitle = 'Add/Edit the list of Publications'; 
  include $path . 'includes/head-admin-responsive.html.php';
?>
  <div class="container"> 
    <div class="content group">
    
      <div class="main">
	<p><a href="/webadmin/">Return to CMS home</a></p>
        <h1>Manage Publications</h1>
        <p><?php echo $msg; ?></p>
        <!-- <p><a href="?add">Add new Publication</a></p> -->
        <form action="" method="post">
          <input type="hidden" name="id" value="<?php htmlout($_POST['id']); ?>">
          <input type="submit" name="action" value="Add new Publication">
        </form>
        
        <p><a href="/webadmin/">Return to HRI CMS home</a></p>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->
  
  <?php include $path . 'includes/footer-cms2.html.php'; ?>
  </body>
</html>
