		<div class="accordion_in">
			<!-- start math visitors submitted phd with HRI faculty -->
			<h3><a href="#<?php echo $id; ?>"><?php echo $section_title; ?></a></h3>
			<div id="<?php echo $id; ?>">
				<?php include 'alumni-thead.inc.html.php'; ?>	
										
				<?php foreach ($visitors_phd as $visitor): ?>
					<tr>
						<td></td><td>
							<!-- Names -->
							<?php htmlout(trim($visitor['name'])); ?>
						</td>
						<!-- current affiliation -->

<!--- BEGIN commented on 3-8-2020 to remove current affilaition

						<td>
							<?php 
								//check current designation and affiliation exists, else display '--'
								if (trim($visitor['desig']) == '' && trim($visitor['affiliation']) == '') { echo '-'; }

								//designation 
								if (trim($visitor['desig'] != ''))
								{
									echo html(trim($visitor['desig'])) . ' ';
								}
								//affiliation
								if (trim($visitor['affiliation']) != '')
								{
									echo html(trim($visitor['affiliation'])) . ', ';
								}
								//place
								if (trim($visitor['place']) != '') 
								{
									htmlout(trim($visitor['place']));
								}
								if (trim($visitor['country']) != 'India' && trim($visitor['country']) != '') 
								{
									echo ', ' . html(trim($visitor['country']));
								}
							?>
						</td>

END commented on 3-8-2020 to remove current affilaition ----->

						<!-- duration -->
						<td>
							<?php  
								if ($visitor['start_year'] != '' && $visitor['end_year'] != '' ) 
								{
									echo html($visitor['start_year']) . ' - ' .html($visitor['end_year']);
								} 
								else { echo '-'; }
							?>
						</td>
					</tr>
				<?php endforeach; ?>
			<?php include 'alumni-end-table.inc.html.php'; ?>
		</div><!-- end #<?php echo $id; ?> -->
	</div><!-- end .accordion_in -->
</div> <!-- end #math-past-members -->

