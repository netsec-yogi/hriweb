<!-- start Physics -->
<h2>Physics</h2>
<div>
	<div id="phy-people">
		<!-- <div class="responsive-tabs">	 -->
		<div class="accordion_in">
			<!-- start phyfac -->
			<h3>Faculty</h3>
			<div>
				<div class="table-container-outer">
					<div class="table-container">
						<table class="tele-directory">
							<thead>
								<tr>
									<th class="name">Name</th>
									<th>Designation</th>
									<th>Email</th>
									<th>Room No.</th>
									<th>Phone Office</th>
									<th>Phone Residence</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($phy_faculty as $phy_fac): ?>
								<tr>
									<!-- Names -->
									<?php 
										echo '<td><a href="/people/Physics/';
										htmlout(trim($phy_fac['email']));
										echo '">';
										htmlout(trim($phy_fac['name'])); 
									?>
									</a></td>
									<!-- designation -->
									<td>
										<?php htmlout($phy_fac['designation']); ?>
									</td>
									<!-- email IDs -->
									<td>
										<?php 
											htmlout(trim($phy_fac['email']));  
											if (trim($phy_fac['email2']) != '' && trim($phy_fac['email2']) != '-') 
											{
												echo ', ';
												htmlout(trim($phy_fac['email2']));
											}
										?>
									</td>
									<!-- Room No -->
									<td>
										<?php htmlout(trim($phy_fac['room_no'])); ?>
									</td>
									<!-- work phone nos -->
									<td>
										<?php 
											htmlout(trim($phy_fac['phone_off1'])); 
											if (trim($phy_fac['phone_off2']) != '' && trim($phy_fac['phone_off2']) != '-' && trim($phy_fac['phone_off2']) != '0') 
											{
												echo ', ';
												htmlout(trim($phy_fac['phone_off2']));
											}
										?>
									</td>
									<!-- residence phone nos -->
									<td>
										<?php  
											htmlout(trim($phy_fac['phone_res1']));
											if (trim($phy_fac['phone_res2']) != '' && trim($phy_fac['phone_res2']) != '-' && trim($phy_fac['phone_res2']) != '0') 
											{
												echo ', ';
												htmlout(trim($phy_fac['phone_res2']));
											}
										?>
									</td>
								</tr>
							<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
			<!-- end phyfac -->
		</div><!-- end .accordion_in -->
