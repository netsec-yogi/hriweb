<ul>
  <?php 

    foreach ($events_discipline as $event_discipline): 
    { 
      
      //to diaplay the date
      echo '<li>' . $event_discipline['start_date'] . ' to ' . $event_discipline['end_date'] . ', ' ; 

      //display the event title in bold face with or without hyperlink

      if (trim($event_discipline['meeting_url']) != '') 
      {
        echo '<strong><a target="_blank" href="' . $event_discipline['meeting_url'] . '">' . $event_discipline['meeting_name'] . ' </a></strong>'; 
      } else 
      {
        echo '<strong>'; 
        htmlout($event_discipline['meeting_name']); 
        echo '</strong>'; 
      }   

      //display description if needed

      if (trim($event_discipline['meeting_url']) == '' && trim($event_discipline['description']) != '') 
      {
         echo ', '; 
         htmlout($event_discipline['description']); 
      }
      echo '</li>'; 
    } 
    endforeach;
  ?>
           
</ul>
