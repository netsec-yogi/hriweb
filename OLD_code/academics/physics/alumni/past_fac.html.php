<!-- start phy past fac-->
<h3><a href="#<?php echo $id; ?>"><?php echo $section_title; ?></a></h3>
<?php include 'alumni-thead.inc.html.php'; ?>	
			
	<?php foreach ($phy_pastfacs as $phy_pastfac): ?>
		<tr>
			<td></td><td>
			<!-- Names -->
			<?php htmlout(trim($phy_pastfac['name'])); ?>
			</td>
			<!-- current affiliation -->

<!--- BEGIN commented on 3-8-2020 to remove current affilaition
			<td>
				<?php 
					//check current designation and affiliation exists, else display '--'
					if (trim($phy_pastfac['desig']) == '' && trim($phy_pastfac['affiliation']) == '') { echo '-'; }
					//designation 
					if (trim($phy_pastfac['desig'] != ''))
					{	
						echo html(trim($phy_pastfac['desig'])) . ' ';
					}
					//affiliation
					if (trim($phy_pastfac['affiliation']) != '')
					{
						echo html(trim($phy_pastfac['affiliation'])) . ', ';
					}
					else { echo '-'; }
					//place
					if (trim($phy_pastfac['place']) != '') 
					{
						htmlout(trim($phy_pastfac['place']));
					}
					if (trim($phy_pastfac['country']) != 'India' && trim($phy_pastfac['country']) != '') 
					{
						echo ', ' . html(trim($phy_pastfac['country']));
					}
				?>
			</td>


END commented on 3-8-2020 to remove current affilaition  ----->

			<!-- duration -->
			<td>
				<?php  
					if ($phy_pastfac['start_year'] != '' && $phy_pastfac['end_year'] != '' ) 
					{
						echo html($phy_pastfac['start_year']) . ' - ' .html($phy_pastfac['end_year']);
					} 
					else { echo '-'; }
				?>
			</td>
		</tr>
	<?php endforeach; ?>
<?php include 'alumni-end-table.inc.html.php'; ?>

