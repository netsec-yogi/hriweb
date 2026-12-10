<?php 
  $pagetitle = 'List Academic Members'; 
  include $path . 'includes/head-admin-responsive.html.php';
?>
  <div class="container">
    <div id="content" class="content group">
    
      <div class="main">
	<p><a href="/webadmin/">Return to CMS home</a></p>
        <div><?php echo $success; ?></div>
        <h1 class="people">List of People</h1>
        <!-- <p><a href="?add">Add new member</a></p> -->
         <div class="table-container-outer">
          <div class="table-container">
            <table class="list">
              <thead>
                <tr>
                  <th></th>
                  <th>Name</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($members as $member): ?>
                  <tr>
                    <td></td>
                    <form action="<?php htmlout($action); ?>" method="post">
                      <td>
                        <?php 
                            htmlout($member['name']); 
                        ?>
                      </td>
                      <td> 
                        <div class="inline-submit">                     
                          <input type="hidden" name="id" value="<?php echo $member['id']; ?>">
                          <input type="submit" name="action" class="submit-button" value="Edit Publication List">
                        </div><!-- end .inline-submit -->
                      </td>
                    </form>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div> <!-- end .table-container -->
        </div><!-- end .table-container-outer -->
        
        <p><a href="../">Return to CMS home</a></p>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->

  <?php include $path . 'includes/footer-cms2.html.php'; ?>
  
  <!-- <div class="foot">
    <footer>
      <div class="update"> 
      <?php //include '../../includes/inc/update.inc.php'; ?>
        </div>

      <?php //include '../../includes/footer.html.php'; ?> -->
  </body>
</html>
