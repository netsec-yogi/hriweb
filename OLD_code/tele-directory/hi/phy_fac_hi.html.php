<!-- start Physics -->
<h2>भौतिकी</h2>
<div>
	<div id="phy-people">
		<!-- <div class="responsive-tabs">	 -->
		<div class="accordion_in">
			<!-- start phyfac -->
			<h3>संकाय सदस्य</h3>
			<div>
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
								<?php foreach ($phy_faculty as $phy_fac): ?>
								<tr>
									<!-- Names -->
									<?php 
										echo '<td><a href="/people/Physics/';
										htmlout(trim($phy_fac['email']));
										echo '">';
										htmlout(trim($phy_fac['name_hi'])); 
									?>
									</a></td>
									<!-- designation -->
                                                                        <td>
                                                                        <?php
                                                                        htmlpurifyout($phy_fac['designation_hi']);
                                                                        ?>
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
