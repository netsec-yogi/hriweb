        <ul>
          <?php 

            foreach ($news as $news_item): 
            { 
              //display the news title in bold face 
              echo '<li><h3 class="news-headline news">'; 
              htmlout($news_item['news_title']); 
              echo ': </h3>'; 
                    
              //display contents which are all non-empty 
              // if (!empty($news_item['news_content'])) 
              // {
              //   echo '<p>';
              //   htmlout($news_item['news_content']); 
              //   echo '</p>';
              // } 
              //display url 
              if (!empty($news_item['news_content2']) && !empty($news_item['url'])) 
              {
                echo '<a target="_blank" href="' . $news_item['url'] . '">Click here</a> ';
                htmlout($news_item['news_content2']); 
                // echo '<br />';
              } 
              elseif (!empty($news_item['url']))
              {
                echo '<a target="_blank" href="' . $news_item['url'] . '">Click here</a> ';
              }
              else
              {
                htmlout($news_item['news_content']);
              }
              // if (!empty($news_item['content2_external']) && !empty($news_item['content2_external'])) 
              // {
              //   echo '<a target="_blank" href="' . $news_item['url'] . '">Click here</a> '; 
              //   htmlout($news_item['content2_external']);
              // } 
              // else 
              // {
              //   echo '<a target="_blank" href="' . $news_item['url'] . '">Click here</a> ';
              // }
               
              echo '</li>'; 
            } 
            endforeach;
          ?>  

        </ul>
  

