<div id="math-past-members">
			<div class="accordion_in">
				<!-- start mathalumni -->
				<h3><a href="#<?php echo $id; ?>"><?php echo $section_title; ?></a></h3>
				<div id="<?php echo $id; ?>">
					<?php include 'alumni-thead.inc.html.php'; ?>	
<br> <b>
 <a href="http://www.hri.res.in/hri-phd-alumni-working-elsewhere-list.pdf" target= "_blank" title="Link will open in a new tab."> Click here </a> to view Ph.D Alumni of HRI working elsewhere. 
</b> <br>

								
						<?php foreach ($alumni as $alumnus): ?>
							<tr>
								<td></td><td>
								<!-- Names -->
								<?php htmlout(trim($alumnus['name'])); ?>
								</td>
								<!-- current affiliation -->
<!--- BEGIN commented on 3-8-2020 to remove current affilaition
								<td>
									<?php 
										//check current designation and affiliation exists, else display '--'
										if (trim($alumnus['desig']) == '' && trim($alumnus['affiliation']) == '') { echo '-'; }
										//designation 
										if (trim($alumnus['desig'] != ''))
										{
											echo html(trim($alumnus['desig'])) . ' ';
										}
										//affiliation
										if (trim($alumnus['affiliation']) != '')
										{
											echo html(trim($alumnus['affiliation'])) . ', ';
										}
										else { echo '-'; }
										//place
										if (trim($alumnus['place']) != '') 
										{
											htmlout(trim($alumnus['place']));
										}
										if (trim($alumnus['country']) != 'India' && trim($alumnus['country']) != '') 
										{
											echo ', ' . html(trim($alumnus['country']));
										}
									?>
								</td>


END commented on 3-8-2020 to remove current affilaition ----->
								<!-- duration -->
								<td>
									<?php  
										if ($alumnus['start_year'] != '' && $alumnus['end_year'] != '' ) 
										{
											echo html($alumnus['start_year']) . ' - ' .html($alumnus['end_year']);
										} 
										else { echo '-'; }
									?>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php include 'alumni-end-table.inc.html.php'; ?>
				</div> <!-- end #<?php echo $id; ?> -->
			</div><!-- end .accordion_in -->
		
