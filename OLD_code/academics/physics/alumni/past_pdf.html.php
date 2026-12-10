<!-- start phya past pdf-->
<h3><a href="#phy-pastpdf"><?php echo $section_title; ?></a></h3>
<?php include 'alumni-thead.inc.html.php'; ?>	
		
<?php foreach ($phy_pastpdfs as $phy_pastpdf): ?>
	<tr>
		<td></td><td>
		<!-- Names -->
		<?php htmlout(trim($phy_pastpdf['name'])); ?>
		</td>
		<!-- current affiliation -->
		<td>
			<?php 
				//check current designation and affiliation exists, else display '--'
				if (trim($phy_pastpdf['desig']) == '' && trim($phy_pastpdf['affiliation']) == '') { echo '-'; }
				//designation 
				if (trim($phy_pastpdf['desig'] != ''))
				{	
					echo html(trim($phy_pastpdf['desig'])) . ' ';
				}
				//affiliation
				if (trim($phy_pastpdf['affiliation']) != '')
				{
					echo html(trim($phy_pastpdf['affiliation'])) . ', ';
				}
				else { echo '-'; }
				//place
				if (trim($phy_pastpdf['place']) != '') 
				{
					htmlout(trim($phy_pastpdf['place']));
				}
				if (trim($phy_pastpdf['country']) != 'India' && trim($phy_pastpdf['country']) != '') 
				{
					echo ', ' . html(trim($phy_pastpdf['country']));
				}
			?>
		</td>
		<!-- duration -->
		<td>
			<?php  
				if ($phy_pastpdf['start_year'] != '' && $phy_pastpdf['end_year'] != '' ) 
				{
					echo html($phy_pastpdf['start_year']) . ' - ' .html($phy_pastpdf['end_year']);
				} 
				else { echo '-'; }
			?>
		</td>
	</tr>
<?php endforeach; ?>
<?php include 'alumni-end-table.inc.html.php'; ?>
