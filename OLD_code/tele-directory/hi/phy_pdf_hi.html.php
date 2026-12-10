<div class="accordion_in">
	<!-- start phy pdf -->
	<h3>पीडीएफ</h3>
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
						<?php foreach ($phy_pdfs as $phy_pdf): ?>
						<tr>
							<!-- Names -->
							<?php 
								echo '<td><a href="/people/Physics/';
								htmlout(trim($phy_pdf['email']));
								echo '">';
								htmlout(trim($phy_pdf['name_hi'])); 
							?>
							</a></td>
							<!-- designation -->
                                                                        <td>
                                                                        <?php
                                                                        htmlpurifyout($phy_pdf['designation_hi']);
                                                                        ?>
                                                                        </td>

							<!-- email IDs -->
							<td>
								<?php 
									htmlout(trim($phy_pdf['email']));  
									if (trim($phy_pdf['email2']) != '' && trim($phy_pdf['email2']) != '-') 
									{
										echo ', ';
										htmlout(trim($phy_pdf['email2']));
									}
								?>
							</td>
							<!-- Room No -->
							<td>
								<?php htmlout(trim($phy_pdf['room_no'])); ?>
							</td>
							<!-- work phone nos -->
							<td>
								<?php 
									htmlout(trim($phy_pdf['phone_off1'])); 
									if (trim($phy_pdf['phone_off2']) != '' && trim($phy_pdf['phone_off2']) != '-' && trim($phy_pdf['phone_off2']) != '0') 
									{
										echo ', ';
										htmlout(trim($phy_pdf['phone_off2']));
									}
								?>
							</td>
							<!-- residence phone nos -->
							<td>
								<?php  
									htmlout(trim($phy_pdf['phone_res1']));
									if (trim($phy_pdf['phone_res2']) != '' && trim($phy_pdf['phone_res2']) != '-' && trim($phy_pdf['phone_res2']) != '0') 
									{
										echo ', ';
										htmlout(trim($phy_pdf['phone_res2']));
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
	<!-- end phy pdf -->
</div><!-- end .accordion_in -->
