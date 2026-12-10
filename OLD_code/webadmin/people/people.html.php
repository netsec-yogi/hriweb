<?php 
  if (isset($_SESSION['people_id'])) { unset($_SESSION['people_id']); }
  $pagetitle = 'List of people'; 
  include $path . 'includes/head-admin-responsive.html.php';
?>
    
  <div class="container">
    <div id="content"  class="content row row-padding group">
      <div class="main">
      <?php if (isset($msg)): ?>
        <div class="success">
          <p><?php echo $msg; ?></p>
        </div><!-- end .success-box -->
      <?php endif; ?>
	<p><a href="/webadmin/">Return to CMS home</a></p>
        <h1>Manage People</h1>
        <p><a href="?add">Add new member</a></p>

        <div class="table-container-outer">
          <div class="table-container">
            <table class="list">
              <thead>
                <tr>
                  <th></th>
                  <th>Name</th>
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
                        <div class="inline-submit">                     
                          <input type="hidden" name="id" value="<?php echo $member['id']; ?>">
                          <input type="submit" name="action" class="submit-button" value="Edit Profile">
                        </div><!-- end .inline-submit -->
                      </td>
                    </form>
		    <form action="/webadmin/people/current-past-positions/" 
method="post">
                      <td> 
                        <div class="inline-submit">                     
                          <input type="hidden" name="id" value="<?php echo $member['id']; ?>">
                          <input type="submit" name="action" class="submit-button" value="Edit Positions 
(current &amp; past)">
                        </div><!-- end .inline-submit -->
                      </td>
                    </form>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div> <!-- end .table-container -->
        </div><!-- end .table-container-outer -->
        <p><a href= "/webadmin/">Return to CMS home</a></p>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->

  <?php include $path . 'includes/footer-cms2.html.php'; ?>
  
  </body>
</html>
