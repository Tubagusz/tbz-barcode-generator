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
			font-size: 8.5px;
		}

		.img-code {
			margin-left: -5px;
		}

		.pn {
			font-size: 9px; 
		}

		.container {
			width: 100%;
			overflow: hidden;
			display: flex;
			justify-content: center;
			align-items: center;
			flex-wrap: wrap;
		}

		.card {
			width: 8cm;
			float: left;
			margin-left: 3px;
			margin-bottom: 2px;
			margin-right: 3px;
			margin-top: 2px;
		}

		.child {
			border: 0.5px solid #000; 
			border-radius: 6px;
			margin: 0.1px;
			margin-bottom: 0.1px;
		}

		.content-1 {
			border: 1px solid #000;
			margin-top: 5px;
			margin-bottom: 0px;
			margin-left: 5px;
			margin-right: 5px;
			padding-bottom: 3px;
		}
		.content-2 {
			border-top: 0 solid #000;
			border-bottom: 1px solid #000;
			border-left: 1px solid #000;
			border-right: 1px solid #000;
			margin-top: 0px;
			margin-bottom: 5px;
			margin-left: 5px;
			margin-right: 5px;
			padding: 5px;
		}

		table, tr, td {
			border-collapse: collapse;
			padding: 0;
		}

		.ml {
			background-color: #000;
			color: #fff;
			font-size: 8px;
			font-weight: bold;
		}
	</style>
</head>
<body>
	<div class="container">
		<?php  
			foreach ($result as $row) :
				$protocol = stripos($_SERVER['SERVER_PROTOCOL'], 'https') === 0 ? 'https://' : 'http://';
				$path = $protocol . $_SERVER['HTTP_HOST'] . "/zte/vendor/barcode.php";
		?>
		<div class="card">
			<div class="child">
				<div class="content-1">
					<table width="100%" border="0">
						<tr>
							<td valign="top" width="auto">
								<img src="<?php echo base_url('assets/img/logo_huawei.png') ?>" style="margin-top: 3px;" width="30">
							</td>
							<td valign="top">
								<table border="0" cellpadding="0" cellspacing="0" style="margin-bottom: 5px;">
									<tr>
										<td valign="top" style="font-size: 5px; padding-top: 1px;">(1P)P/N:</td>
										<th style="font-size: 11px;">50084756</th>
									</tr>
								</table>
								<span style="font-size: 5px; font-weight: bold;  letter-spacing: 0.3px;">(S)SN:<?php echo $row->sn ?></span> <br>
								<img class="img-code" src="<?php echo $path . "?text=" . $row->sn; ?>" width="142" height="13">
							</td>
							<td valign="top" style="padding-left: 10px;">
								<br>
								<span style="font-size: 5px; font-weight: bold; letter-spacing: 0.3px;">HW M.:HG8M8145V5G252</span> <br>
								<span style="font-size: 5px; font-weight: bold; letter-spacing: 0.3px;">S/W VER:V5R022C10S197</span>
							</td>
							<td align="right" valign="top" style="padding-top: 1px;">
								<span class="ml">&nbsp;&nbsp;ML&nbsp;&nbsp;</span>
							</td>
						</tr>
					</table>
				</div>
				<div class="content-2">
					<table width="100%" border="0" style="margin-top: -3px;">
						<tr>
							<td valign="top" width="auto">
								<span style="font-size: 5px; font-weight: bold; letter-spacing: 0.3px;">(23S)MAC:<?php echo $row->mac ?></span> <br>
								<img style="margin-left: -7px; margin-bottom: 2px; margin-top: 2px" src="<?php echo $path . "?text=" . $row->mac; ?>" width="120" height="13">
								<span style="font-size: 5px; font-weight: bold; letter-spacing: 0.3px;">(30S)PON:<?php echo $row->pon ?></span> <br>
								<img style="margin-left: -7px; margin-top: 1px" src="<?php echo $path . "?text=" . $row->pon; ?>" width="150" height="13">
							</td>
							<td valign="top" align="right" style="padding-left: 10px;">
								<br>
								<span style="font-size: 5px; font-weight: bold; letter-spacing: 0.3px;">Open ONT Retail Dualband Support Mesh</span>
							</td>
						</tr>
					</table>
					<table width="100%" border="0" cellpadding="0" cellspacing="0" style="margin-top: 3px; margin-bottom: -2px;">
						<tr>
							<th colspan="2" style="text-align: left;">
								<span style="font-size: 5px; font-weight: bold; letter-spacing: 0.3px;">Description:EchoLife HG8145V5,GPON Terminal,SC/UPC,European Standard</span>
							</th>
						</tr>
						<tr>
							<th style="text-align: left;">
								<span style="font-size: 5px; font-weight: bold; letter-spacing: 0.3px;">Adapter,English,For Indonesia Telkom</span>
							</th>
							<th style="text-align: right;">
								<span style="font-size: 5px; font-weight: bold; letter-spacing: 0.3px;">MadeinChina</span>
							</th>
						</tr>
					</table>
				</div>
			</div>
		</div>
		<?php endforeach ?>
	</div>
</body>
</html>