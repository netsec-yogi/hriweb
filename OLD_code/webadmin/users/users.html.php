<?php 
  $pagetitle = 'Manage Users';
  include $path . 'includes/head-admin-responsive.html.php';
?>
  <div class="container">
    <div class="content group">
      <div class="main">
	<p><a href="/webadmin/">Return to CMS home</a></p>
        <h1>Manage Users</h1>
        <p><a href="?add">Add new user</a></p>
        <ul class="users-list">
          <?php foreach ($users as $user): ?>
            <li>
              <form action="" method="post">
                <div class="label">
                  <label for="action" class="label name-list"><?php htmlout($user['email']); ?></label>
                  <div class="inline-submit">  
                    <input type="hidden" name="people_id" value="<?php echo $user['people_id']; ?>">
                    <input type="submit" class="inline-button" name="action" value="Edit">
                    <input type="submit" class="inline-button button2" name="action" value="Delete Password">
                    <input type="submit" class="inline-button button-last" name="action" value="Delete User">
                  </div>
                </div><!-- end .label -->
              </form>
            </li>
          <?php endforeach; ?>
        </ul>
        <p><a href="/webadmin/">Return to HRI CMS home</a></p>
        <?php include $path . 'webadmin/logout.inc.html.php'; ?>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->
  
      <?php include $path . 'includes/footer-cms2.html.php'; ?>
  </body>
</html>
