<div class="accordion_in">
	<!-- start math pdf -->
	<h3><a href="#math-pdf">पीडीएफ</a></h3>
	<div id="math-pdf">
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
						<?php foreach ($math_pdfs as $math_pdf): ?>
						<tr>
							<!-- Names -->
							<?php 
								echo '<td><a href="/people/Mathematics/';
								htmlout(trim($math_pdf['email']));
								echo '">';
								htmlout(trim($math_pdf['name_hi'])); 
							?>
							</a></td>
							<td>
                                                                        <?php
                                                                        htmlpurifyout($math_pdf['designation_hi']);
                                                                        ?>
                                                                        </td>
							<!-- email IDs -->
							<td>
								<?php 
									htmlout(trim($math_pdf['email']));  
									if (trim($math_pdf['email2']) != '' && trim($math_pdf['email2']) != '-') 
									{
										echo ', ';
										htmlout(trim($math_pdf['email2']));
									}
								?>
							</td>
							<!-- Room No -->
							<td>
								<?php htmlout(trim($math_pdf['room_no'])); ?>
							</td>
							<!-- work phone nos -->
							<td>
								<?php 
									htmlout(trim($math_pdf['phone_off1'])); 
									if (trim($math_pdf['phone_off2']) != '' && trim($math_pdf['phone_off2']) != '-' && trim($math_pdf['phone_off2']) != '0') 
									{
										echo ', ';
										htmlout(trim($math_pdf['phone_off2']));
									}
								?>
							</td>
							<!-- residence phone nos -->
							<td>
								<?php  
									htmlout(trim($math_pdf['phone_res1']));
									if (trim($math_pdf['phone_res2']) != '' && trim($math_pdf['phone_res2']) != '-' && trim($math_pdf['phone_res2']) != '0') 
									{
										echo ', ';
										htmlout(trim($math_pdf['phone_res2']));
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
	<!-- end math pdf -->
</div><!-- end .accordion_in -->
