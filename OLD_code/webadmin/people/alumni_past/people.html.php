<?php 
  $pagetitle = 'List of people'; 
  include $path . 'includes/head-admin-responsive.html.php';
?>
    
  <div class="container">
    <div id="content"  class="content row row-padding group">
      <div class="main">
	<p><a href="/webadmin/">Return to CMS home</a></p>
      <?php if (isset($msg)): ?>
        <div class="success">
          <p><?php echo $msg; ?></p>
        </div><!-- end .success-box -->
      <?php endif; ?>
        <h1>Manage People</h1>
        <p><a href="?add">Add new member</a></p>
        <div class="table-container-outer">
          <div class="table-container">
            <table class="list">
              <thead>
                <tr>
                  <th></th>
                  <th>Name</th>
                  <th>Current Status</th>
                  <th colspan="2">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($members as $member): ?>
                  <tr>
                    <td></td>
                    <form action="" method="post">
                      <td>
                        <?php 
                            echo html($member['first_name']) . ' ' . html($member['middle_name']) . ' ' . html($member['last_name']); 
                        ?>
                      </td>
                      <td>
                        <?php 
                          echo  htmlout($member['mem_status']);
                        ?>
                      </td>
                      <td> 
                        <div class="inline-submit">                     
                          <input type="hidden" name="id" value="<?php echo $member['id']; ?>">
                          <input type="submit" name="action" class="submit-button" value="Edit">
                        </div><!-- end .inline-submit -->
                      </td>
                      <td>
                        <div class="inline-submit"><input type="submit" name="action" class="submit-button" value="Manage Current Affiliation"></div><!-- end .inline-submit -->
                      </td>
                    </form>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div> <!-- end .table-container -->
        </div><!-- end .table-container-outer -->
        <p><a href="/webadmin/">Return to HRI-CMS home</a></p>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->

  <?php include $path . 'includes/footer-cms2.html.php'; ?>
  
  </body>
</html>
