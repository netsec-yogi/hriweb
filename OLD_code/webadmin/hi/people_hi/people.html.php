<?php 
  $pagetitle = 'List People'; 
  include $path . 'includes/head-admin-responsive.html.php';
?>
    <div class="container">
      <div id="content" class="row row-padding content group">
        <div class="main">
          <p><a href="..">Return to CMS home</a></p>
          <h1>Manage People</h1>
          <!-- <p><a href="?add">Add new member</a></p> -->
          <div class="table-container-outer">
            <div class="table-container">
              <table class="list">
                <thead>
                  <tr>
                    <th></th>
                    <th colspan="2">Name (both English and Hindi)</th>
                    <th>Action</th>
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
                              echo html($member['first_name_hi']) . ' ' . html($member['middle_name_hi']) . ' ' . html($member['last_name_hi']); 
                          ?>
                        </td>
                        <td> 
                          <div class="inline-submit">                     
                            <input type="hidden" name="id" value="<?php echo $member['id']; ?>">
                            <?php if (!isset($member['last_name_hi'])) { ?>
                              <input type="submit" name="action" class="submit-button" value="Add Hindi Name">
                            <?php } else { ?>
                              <input type="submit" name="action" class="submit-button" value="Edit Hindi Name">
                            <?php } ?>
                          </div><!-- end .inline-submit -->
                        </td>
                      </form>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div> <!-- end .table-container -->
          </div><!-- end .table-container-outer -->
          
          <p><a href="..">Return to CMS home</a></p>
        </div><!-- end .main -->
      
      </div><!-- end .content -->
    </div><!--End of .container -->
  
    <?php include $path . 'includes/footer-cms.html.php'; ?>
  </body>
</html>
