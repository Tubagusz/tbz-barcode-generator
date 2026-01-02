<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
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

		h1, p {
			margin: 0;
			padding: 0;
		}

		h1 {
			font-size: 35px;
		}

		p {
			font-size: 12px;
		}

		img {
			margin-left: -8px;
			margin-bottom: -2px;
			margin-top: 2px;
		}

		.container {
			display: flex;
			flex: 1;
			flex-direction: row;
			align-items: center;
			justify-content: left;
			flex-wrap: wrap;
			gap: 8px;
		}

		.card {
			flex: 0 0 calc(25% - 12px);
			box-sizing: border-box;
			border: 1px solid #000;
			border-radius: 5px;
			padding-left: 12px;
			padding-right: 12px;
			padding-top: 10px;
			padding-bottom: 10px;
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
			<h1>ZTE</h1>
			<p>Product <?php echo $row->product ?></p>
			<p>Model <?php echo $row->model ?></p>
			<p><img src="<?php echo $path . "?text=" . $row->en; ?>" width="160" height="25"></p>
			<p>EN: <?php echo $row->en ?></p>
			<p><img src="<?php echo $path . "?text=" . $row->sn; ?>" width="160" height="25"></p>
			<p>GPON SN: <?php echo $row->sn ?></p>
			<p><img src="<?php echo $path . "?text=" . $row->mac; ?>" width="160" height="25"></p>
			<p>MAC: <?php echo $row->mac ?></p>
		</div>
		<?php endforeach ?>
	</div>
</body>
</html>