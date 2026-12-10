	<!-- start Administration -->
	<h2>प्रशासन</h2>
	<div>
	  <h3>गणित के संकाय सदस्य</h3>
	  <div class="table-container-outer">
	    <div class="table-container">
	      <table class="tele-directory">
		<thead>
		  <tr>
		    <th class="name">नाम</th>
		    <th>पदनाम</th>
		    <th>ईमेल</th>
		    <th>कक्ष संख्या</th>
		    <th>फोन: कार्यालय</th>
		    <th>फोन: निवास</th>
		  </tr>
		</thead>
		<tbody>
		  <?php foreach ($admin_members as $admin): ?>
		  <tr>
		    <!-- Names -->
		    <?php 
		       echo '<td><a href="/people/Administration/';
		       if (trim($admin['email']) != '' AND trim($admin['email']) != '-') { htmlout(trim($admin['email'])); }
		       else { htmlout(trim($admin['name_lower'])); }
		       echo '">';
		       htmlout(trim($admin['name_hi'])); 
		    ?>
                   </a></td>
		   <td>
                   	<?php
                           htmlpurifyout($admin['designation_hi']);
                        ?>
                   </td>

                   <!-- email IDs -->
                   <td>					
		     <?php 	
			htmlout(trim($admin['email']));  					
			if (trim($admin['email2']) != '' && trim($admin['email2']) != '-') 
			{
			   echo ', ';
			   htmlout(trim($admin['email2']));
			}
		      ?>					
		   </td>
		   <!-- Room No -->
		   <td><?php htmlout(trim($admin['room_no'])); ?></td>
		   <!-- work phone nos -->
		   <td>
		   <?php 
			htmlout(trim($admin['phone_off1'])); 
			if (trim($admin['phone_off2']) != '' && trim($admin['phone_off2']) != '-') 
			{
				echo ', ';
				htmlout(trim($admin['phone_off2']));
			}
		    ?>
		   </td>
		   <!-- residence phone nos -->
		   <td>
		     <?php  
			htmlout(trim($admin['phone_res1']));
			if (trim($admin['phone_res2']) != '' && trim($admin['phone_res2']) != '-') 
			{
				echo ', ';
				htmlout(trim($admin['phone_res2']));
			}
		     ?>
		   </td>
		</tr>
		<?php endforeach; ?>
             </tbody>
	</table>
      </div>
    </div>
</div><!-- end Administration -->
