<?php 
  if (isset($_SESSION['people_id'])) { unset($_SESSION['people_id']); }
  $pagetitle = 'List of people'; 
  include $path . 'includes/head-admin-responsive.html.php';
?>
    
  <div class="container">
    <div id="content"  class="content row row-padding group">
      <div class="main">
        <?php if (isset($_SESSION['msg'])): ?>
          <div class="success-box">
            <p><?php htmlout($_SESSION['msg']); ?></p>
          </div><!-- end .success-box -->
          <div class="space15"></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['response_msg'])): ?>
          <div class="error-box">
            <p><?php htmlout($_SESSION['response_msg']); ?></p>
          </div><!-- end .error-box -->
          <div class="space15"></div>
        <?php endif; ?>
        <h1>Manage Adjunct Faculty</h1>
        <div class="blue-box">
            <p>
              If the adjunct faculty is a former member of this institute and his/her name is not appearing below, please edit the status of the member by clicking the 'Edit' button in <a href="/webadmin/people/alumni_past">this</a> page.
            </p>
          </div><!-- end .blue-box -->
          <div class="space15"></div>
        <p><a href="?add">Add new member</a></p>
        <div class="table-container-outer">
          <div class="table-container">
            <table class="list">
              <thead>
                <tr>
                  <th></th>
                  <th>Name</th>
                  <th>Discipline</th>
                  <th>Status</th>
                  <th colspan="3">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($members as $member): ?>
                  <tr>
                    <td></td>
                      <td> <?php htmlout($member['name']); ?> </td>
                      <td> <?php htmlout($member['dept']); ?> </td>
                      <td> <?php htmlout($member['mem_status']); ?> </td>
                      <form action="" method="post">
                        <td> 
                          <div class="inline-submit">                     
                            <input type="hidden" name="id" value="<?php htmlout($member['id']); ?>">
                            <input type="hidden" name="mem_status_id" value="<?php htmlout($member['current_status']); ?>">
                            <input type="hidden" name="mem_status" value="<?php htmlout($member['mem_status']); ?>">
                            <input type="submit" name="action" class="submit-button" value="Edit">
                          </div><!-- end .inline-submit -->
                        </td>
                      </form>
            
                      <form action="" method="post">
                        <td>
                          <div class="inline-submit">  
                            <input type="hidden" name="id" value="<?php htmlout($member['id']); ?>">
                            <input type="hidden" name="mem_status_id" value="<?php htmlout($member['current_status']); ?>">
                            <input type="hidden" name="mem_status" value="<?php htmlout($member['mem_status']); ?>">
                            <input type="submit" name="action" class="submit-button" value="Manage Current Affiliation">
                          </div><!-- end .inline-submit -->
                        </td>
                    </form>

                    <form action="" method="post">
                        <td> 
                          <div class="inline-submit">                     
                            <input type="hidden" name="id" value="<?php htmlout($member['id']); ?>">
                            <input type="hidden" name="mem_status_id" value="<?php htmlout($member['current_status']); ?>">
                            <input type="submit" name="action" class="submit-button" value="Delete">
                          </div><!-- end .inline-submit -->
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

  <?php include $path . 'includes/footer-cms.html.php'; ?>
  
  <!-- div class="foot">
    <footer>
      <div class="update"> 
      <?php //include '../../includes/inc/update.inc.php'; ?>
        </div>

      <?php //include '../../includes/footer.html.php'; ?> -->
  </body>
</html>
