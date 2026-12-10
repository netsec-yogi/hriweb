<?php 
  $pagetitle = 'Search News';
  include $path . 'includes/head-admin-responsive.html.php'; 
?>
   <div class="container">
      <div id="content" class="row row-padding content group">
        <div class="main">
          <p><a href="/webadmin/">Return to HRI CMS home</a></p>
          
          <h1>Manage News</h1>
          <p><a href="?add">Add new news item</a></p>
          <form action="" method="get">
            <p>View news satisfying the following criteria:</p>

            <div class="label">
              <label for="news_date">By date:</label>
              <select name="news_date" id="news_date">
                <option value="">Any date</option>
                <?php foreach ($news as $news_item): ?>
                  <option value="<?php htmlout($news_item['news_id']); ?>"><?php
                      htmlout($news_item['news_date']); ?></option>
                <?php endforeach; ?>
              </select>
            </div><!--end .label -->

            <div class="label">
              <label for="news_content">By content:</label>
              <select name="news_content" id="news_content">
                <option value="">Any content</option>
                <?php foreach ($news as $news_item): ?>
                  <option value="<?php htmlout($news_item['news_id']); ?>"><?php
                      htmlout($news_item['news_content']); ?></option>
                <?php endforeach; ?>
              </select>
            </div> <!--end .label -->

            <div class="label">
              <label for="text">Containing text:</label>
              <input type="text" name="text" id="text">
            </div><!--end .label -->

            <div class="inline-submit">
              <input type="hidden" name="action" value="search">
              <input type="submit" class="inline-button" value="Search">
            </div><!--end .inline-submit -->
          </form>
	<p><a href="/webadmin/">Return to CMS home</a></p>         
          
        </div><!--End of .main -->
        </div><!--End of .content, .group -->
      </div><!--End of .container -->
    <?php include $path . 'includes/footer-cms2.html.php'; ?>
      
  </html>
