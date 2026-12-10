<?php 
  $path = '/var/www/htdocs/'; 
  $pagetitle = 'Log In'; 
  include $path . 'includes/head-admin.html.php';
  // include $path . '_includes/helpers.inc.php';
?>
    <div class="content group">
    
      <div class="main">
        <h1>Manage Subgroups in Physics</h1>
        <p><a href="?add">Add new subgroup in Physics</a></p>
        <table class="list">
          <thead><tr>
            <th></th>
            <th>Subgroup Name</th>
            <th>Short Name</th>
            <th>Action</th>
          </tr></thead><tbody>
          <?php foreach ($phy_subgps as $phy_subgp): ?>
            <tr>
              <form action="" method="post">
                <td></td><td>
                  <?php 
                    htmlout($phy_subgp['subgp_name']); 
                    echo '</td><td>';
                    htmlout($phy_subgp['short_name']); 
                    echo '</td><td>';
                  ?>
                <!-- <div> -->
                  <input type="hidden" name="id" value="<?php
                      echo $phy_subgp['id']; ?>">
                  <input type="submit" name="action" value="Edit">
                <!-- </div> -->
              </td>
              </form>
            </tr>
          <?php endforeach; ?>
        </tbody></table>
        <p><a href="../">Return to CMS home</a></p>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->
  
  <div class="foot">
    <footer>
      <div class="update"> 
      <?php include '../../includes/inc/update.inc.php'; ?>
        </div>

      <?php include '../../includes/footer.html.php'; ?>
  </body>
</html>
