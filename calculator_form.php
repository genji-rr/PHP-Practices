<?php
	include_once( 'namespace.calculator.php' );

	function process_form() {
		$numbers = trim(str_ireplace(' ', '', $_POST['numbers']));
        $numbers = explode( ',', $numbers );

        switch ( strtolower( $_POST['submit'] ) ) {
            case 'add':
                return \calculator\add($numbers);
                break;
            case 'multiply':
                return \calculator\multiply($numbers);
                break;
            case 'average':
                return \calculator\average($numbers);
            default:
                return $_POST['numbers'];
                break;
        }
	} 
	
	?>
    <style>
        body {
	background: #333333;
	font-size: 2rem;
	color: #FFFFFF;
}
main {
	width: 600px;
	margin: 0 auto;
	background: #FFFFFF;
	padding: 30px;
	color: #000000;
}

div {
	margin: 10px 5px;
}

input,
textarea {
	width: 50%;
	padding: 7px;
	color: #333333;
	font-size: 2rem;
}

textarea {
	width: 100%;
	height: 400px;
}

input:submit {
	width: 250px;
}

pre {
	font-size: 1.2rem;
	color: #880000;
	background: #EFEFEF;
	padding: 15px;
	margin: 30px 0;
}
    </style>
	
	<!DOCTYPE html>
	<html>
		<head>
			<title>Calculator</title>
			<meta name="author" value="Joe Casabona" />
			<link rel="stylesheet" href="style.css" />
		</head>
		<body>
			<main>
				<?php 
					if ( isset( $_POST['submit'] ) ) {
						$result  = process_form();
					} 
				?>
				<form name="array-calc" method="POST">
					<div>
						<label for="numbers">Numbers (comma separated, no spaces):</label>
						<input type="text" name="numbers" placeholder="1,1,2,3,5,8,13" value="<?php if (isset($result)) echo $result; ?>" />
					</div>
					<div>
							<input type="submit" name="submit" value="Add" />
							<input type="submit" name="submit" value="Multiply" />
							<input type="submit" name="submit" value="Average" />
							<button name="clear" value="Clear" onpress="this.numbers.value='';">Clear All</button>
					</div>
				</form>	
			</main>
		</body>
	</html>