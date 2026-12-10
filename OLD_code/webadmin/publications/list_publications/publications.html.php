<?php 
  $pagetitle = 'Add/Edit the list of Publications'; 
  include $path . 'includes/head-admin-responsive.html.php';
?>
  <div class="container">
    <div class="content group">
      <div class="main">
        <div><?php echo $success; ?></div>
        <!-- come back here to add the author's name -->
	<p><a href="/webadmin/">Return to CMS home</a></p>
        <h1>Manage Publications</h1>
        <p><?php echo $msg; ?></p>
        <!-- <p><a href="?add">Add new Publication</a></p> -->
        <!-- add new publication -->
        <form action="?add" method="post">
          <div class="row group form-elements">
            <input type="hidden" name="id" value="<?php htmlout($_POST['id']); ?>">
            <input type="submit" name="action" class="new" value="Add new Publication">
          </div>
        </form>

        <!-- list publications to edit -->
         <div class="table-container-outer">
          <div class="table-container">
            <table class="list">
              <thead>
                <tr>
                  <th></th>
                  <th>Name</th>
                  <th colspan="4">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php $publication = ''; ?>
                <?php foreach ($publications as $publication): ?>
                  <tr>
                    <td></td>
                    <form action="" method="post">
                      <td>
                        <div>
                          <!-- publication title -->
                          <strong><?php htmlpurifyout($publication['pub_title']); ?></strong>
                          
                          <!-- preprint/accepted/published -->
                          <?php 
                            if ($publication['preprint_pub'] == 'preprint' || $publication['preprint_pub'] == 'to appear')
                            {
                              echo html(trim($publication['preprint_pub'])) . ' '; 
                            }
                          ?>
                          
                          <!-- name of the journal -->
                          <?php  if ($publication['journal_name'] != ''):  ?>
                          <span class="journal_name"><?php htmlout(trim($publication['journal_name'])); ?></span>
                          <?php endif; ?>

                           <!-- year of publication -->
                           <?php echo ' ' . html(trim($publication['pub_year'])); ?>
                        </div>
                      </td>
                      <td>
                        <input type="hidden" name="id" value="<?php
                          $authorid = preg_split("/[\s,]+/", $publication['author_id']);
                          foreach ($authorid as $key => $value) 
                          {
                            if ($_POST['id'] == $value) 
                              { 
                                $id = $_POST['id']; 
                                echo $id;
                              }
                          } ?>">

                        <input type="hidden" name="publication_id" value="<?php echo $publication['publication_id']; ?>">
                        <input type="submit" name="action" class="inline-edit" value="Edit Publication" />
                      </td>
                      <td> 
                        <input type="submit" name="action" class="inline-edit" value="Edit Authors" />
                      </td>
                      <td>
                        <input type="submit" name="action" class="inline-edit" value="Manage Top5" />
                      </td>
                     <td>
                        <input type="submit" name="action" class="inline-edit" value="Delete" />
                      </td>
		      
                    </form>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div> <!-- end .table-container -->
        </div><!-- end .table-container-outer -->

       
        <p><a href="../">Return to Publications home</a></p>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->
  <?php include $path . 'includes/footer-cms2.html.php'; ?>
  
  <!-- <div class="foot">
    <footer>
      <div class="update"> 
      <?php //include $path . 'includes/inc/update.inc.php'; ?>
        </div>

      <?php //include $path . 'includes/footer.html.php'; ?> -->
  </body>
</html>
