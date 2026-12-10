<?php 
  include_once '/usr/src/_includes/helpers.inc.php'; 
?> 

<div class="row">
  <div class="feature-col news">

    <h2>समाचार</h2>

        <ul>
          <?php 

            foreach ($news_hi as $news_item): 
            { 
              //display the news title in bold face
              if (!empty($news_item['news_title_hi'])) 
              {
                echo '<li><strong>'; 
                htmlout($news_item['news_title_hi']); 
                echo ': </strong>'; 
              }

              //display contents which are all non-empty 
              /*if (!empty($news_item['news_content'])) 
              {
                echo '<p>';
                htmlout($news_item['news_content']); 
                echo '</p>';
              } */
              
              //display url 
              if (!empty($news_item['news_content2_hi']) && empty($news_item['url_hi']) && !empty($news_item['url'])) 
              {
                htmlout($news_item['news_content2_hi']); 
                echo ' <a target="_blank" href="' . $news_item['url'] . '">यहाँ क्लिक करें।</a></li> ';
              }
              elseif (!empty($news_item['news_content2_hi']) && !empty($news_item['url_hi'])) 
              {
                htmlout($news_item['news_content2_hi']); 
                echo ' <a target="_blank" href="' . $news_item['url_hi'] . '">यहाँ क्लिक करें।</a></li> ';
                // echo '<br />';
              } 
              elseif (!empty($news_item['url_hi']))
              {
                echo '<a target="_blank" href="' . $news_item['url_hi'] . '">यहाँ क्लिक करें।</a></li> ';
              } 
              elseif (!empty($news_item['news_title_hi']) && !empty($news_item['url'])) 
              {
                echo '<a target="_blank" href="' . $news_item['url'] . '">यहाँ क्लिक करें।</a></li> ';
              }
             
            } 
            endforeach;
          ?>  

        </ul>
<!-- Commented More news line on 27-8-2020 Sanjai --->
<!---        <p class="more"><a href="/news/hi/">अधिक समाचार &gt;&gt;</a></p>  --->

    </div><!-- end .news -->

