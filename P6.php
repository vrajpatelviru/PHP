<html>
<head>
</head>
<body>
<form  method="post">
	<table border="1px">
		<tr>
			<td>Enter the number</td>
			<td><input type="number" name="number"></td>
		</tr>
		<tr>
			<td colspan="2">
				<input type="submit" name="submit">
			</td>

		</tr>
		<tr>
			<td colspan="2">
				<?php
					if(isset($_POST['submit'])){
						$num = $_POST['number'];
						if(empty($_POST['number'])){
							echo 'Pleace enter number';
						}else{
							$num = $_POST['number'];
							if($num % 2 == 0){
								echo $num.'is even number:';
							}else{
								echo $num.'is odd number:';
							}
						}
					}
				?>
			</td>
		</tr>
	</table>
</form>
</body>
<html>