	<div class="table-container-outer">
		<!-- <div class="table-container-fade"></div> -->
		<div class="table-container">
			<table class="list">
				<thead>
					<tr>
						<th>S.No</th>
						<th>Name of the Events/Meetings</th>
						<th colspan="2">Duration</th>
					</tr>
				</thead>
				
				<tbody>
				<!-- name of the meeting -->
				<?php 

					foreach ($meetings as $meeting): 
					
						echo '<tr><td></td>';

						//name of the event/meeting with hyperlink to the url
						if (!empty($meeting['meeting_url'])) 
						{
							echo '<td><strong><a target="_blank" href="' . $meeting['meeting_url'] . '">';
							htmlout($meeting['meeting_name']); 
							echo '</a></strong></td>';
						} else 
						{
							echo '<td><strong>';
							htmlout($meeting['meeting_name']); 
							echo '</a></strong></td>';	
						}
						
						//check for continuation after a start break
						if (!empty($meeting['cont_start_date']) && $meeting['cont_start_date'] != '00-00-0000' && 
								!empty($meeting['cont_end_date']) && $meeting['cont_end_date'] != '00-00-0000') 
						{
							//includes them as well
							echo '<td colspan="2">';
							htmlout($meeting['start_date']); 
							echo ' to ';
							htmlout($meeting['end_date']); 
							echo ' and ';

							htmlout($meeting['cont_start_date']); 
							echo ' to ';
							htmlout($meeting['cont_end_date']);
							echo '</td></tr>';
						} 
						elseif (!empty($meeting['approx_time']) && empty($meeting['start_date']) && empty($meeting['end_date']))
						{ 
							//there are no dates; only the duraion is available
							echo '<td colspan="2">';
							htmlout($meeting['approx_time']);
							echo '</td></tr>';
						} 

						else 
						{
							//proper start and end dates are present...
							echo '<td>';
							if ($meeting['start_date'] != '00-00-0000') { htmlout($meeting['start_date']); }
							echo '</td><td>';
							if ($meeting['end_date'] != '00-00-0000') { htmlout($meeting['end_date']); }
							
							echo '</td></tr>';

						}
						
						// echo '<tr>';
					endforeach; ?>
				
				</tbody>
			</table>

		</div>
	</div>

