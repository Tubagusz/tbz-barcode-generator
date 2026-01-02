<?php if (!isset($is_continuation) || !$is_continuation) : ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Laporan</title>
	<style>
		@page {
			size: 320mm 480mm portrait;
			margin: 5mm;
		}

		body {
			margin: 0;
			padding: 0;
			font-family: Arial, sans-serif;
		}

		p {
			margin-top: 0;
			font-size: 9px;
		}

		.img-code {
			margin-left: -5px;
			margin-bottom: 1px;
			margin-top: 1px;
		}

		.container {
			width: 100%;
			overflow: hidden;
		}

		.card {
			width: 5.5cm;
			height: 4.5cm;
			float: left;
			margin-left: 4px;
			margin-bottom: 0.5px ;
			overflow: hidden;
		}

		.child {
			border: 0.5px solid #000; 
			margin-left: 5px;
			margin-bottom: 15px;
			border-radius: 3px;
			padding-top: 10px;
			padding-left: 10px;
			padding-right: 10px;
			padding-bottom: 12px;
		}

		table, tr, td {
			border-collapse: collapse;
		}


	</style>
</head>
<body>
	<div class="container">
<?php endif; ?>

		<?php foreach ($result as $row) : ?>
		<div class="card">
			<div class="child">
				<table width="100%">
					<tr>
						<td>
							<img src="<?php echo base_url('assets/img/logo.png') ?>" width="40" style="margin-bottom: 3px;">
							<p>Product <?php echo $row->product ?></p>
							<p>Model <?php echo $row->model ?></p>
							<p class="img-code"><?php echo $row->barcode_en; ?></p>
							<p>EN: <?php echo $row->en ?></p>
							<p class="img-code"><?php echo $row->barcode_sn; ?></p>
							<p>GPON SN: <?php echo $row->sn ?></p>
							<p class="img-code"><?php echo $row->barcode_mac; ?></p>
							<p>MAC: <?php echo $row->mac ?></p>
						</td>
						<td valign="top">
							<img src="<?php echo base_url('assets/img/label.png') ?>" style="margin-top: -5px; margin-left: 25px; margin-right: -5px;" width="30" alt="">
							<center>
								<img src="<?= base_url('assets/img/qr/' . $row->sn . '.png') ?>" width="28" alt="GPON SN" style="margin: auto; margin-bottom: 3px; margin-top: 3px;">
								<p>GPON SN</p>
								<img src="<?= base_url('assets/img/qr/' . $row->mac . '.png') ?>" width="28" alt="MAC" style="margin: auto; margin-bottom: 3px; margin-top: 3px;">
								<p>MAC</p>
							</center>
						</td>
					</tr>
				</table>
			</div>
		</div>
		<?php endforeach ?>

<?php if (!isset($is_continuation) || !$is_continuation) : ?>
	</div>
</body>
</html>
<?php endif; ?>