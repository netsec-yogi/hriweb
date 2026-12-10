	<div class="accordion_in">
		<!-- <div class="responsive-tabs">	 -->
			<!-- start math alumni submitted phpd elsewhere-->
			<h3><a href="#<?php echo $id; ?>"><?php echo $section_title; ?></a></h3>
			<div id="<?php echo $id; ?>">
				<?php include 'alumni-thead.inc.html.php'; ?>	
							
					<?php foreach ($alumni_submitted_elsewhere as $alumnus2): ?>
						<tr>
							<td></td><td>
							<!-- Names -->
							<?php htmlout(trim($alumnus2['name'])); ?>
							</td>
							<!-- current affiliation -->

<!--- BEGIN commented on 3-8-2020 to remove current affilaition

							<td>
								<?php 
									//check current designation and affiliation exists, else display '--'
									if (trim($alumnus2['desig']) == '' && trim($alumnus2['affiliation']) == '') { echo '-'; }
									//designation 
									if (trim($alumnus2['desig'] != ''))
									{
										echo html(trim($alumnus2['desig'])) . ' ';
									}
									///affiliation
									if (trim($alumnus2['affiliation']) != '')
									{
										echo html(trim($alumnus2['affiliation'])) . ', ';
									}
									else { echo '-'; }
									//place
									if (trim($alumnus2['place']) != '') 
									{
										htmlout(trim($alumnus2['place']));
									}
									if (trim($alumnus2['country']) != 'India' && trim($alumnus2['country']) != '') 
									{
										echo ', ' . html(trim($alumnus2['country']));
									}
								?>
							</td>
END  commented on 3-8-2020 to remove current affilaition -----> 

							<!-- duration -->
							<td>
								<?php  
									if ($alumnus2['start_year'] != '' && $alumnus2['end_year'] != '' ) 
									{
										echo html($alumnus2['start_year']) . ' - ' .html($alumnus2['end_year']);
									} 
									else { echo '-'; }
								?>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php include 'alumni-end-table.inc.html.php'; ?>
			</div><!-- end #<?php echo $id; ?> -->
	</div><!-- end .accordion_in -->
