	<!-- start Direct Numbers -->
	<h2>प्रत्यक्ष संख्या</h2>
	<div>
		<h3>एच. आर. आई. प्रत्यक्ष संख्या:</h3>
		<div class="table-container-outer">
			<div class="table-container">
				<table class="tele-directory">
					<tbody>
						<?php foreach ($hri_direct_nos as $hri_direct_no): ?>
						<tr>
							<td>
								<?php htmlout(trim($hri_direct_no['common_service'])); ?>
							</td>
							<td>
								<?php htmlout(trim($hri_direct_no['telephone'])); ?>
							</td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div><!-- end Direct numbers -->
</div><!-- end .responsive-tabs -->