<?php
function process_form() {
    
    $email_text = "Hey! You have a new message from your website contact form at " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] . "\r\n\n";
    
    $name = '';
    $email = '';
    $message = '';

    
    foreach( $_POST as $label => $value ) {
        if ( 'submit' !== $label ) {
            
            $val = htmlspecialchars($value);
            $email_text .= ucfirst( $label ) . ': ' . $val . "\r\n";

            if ($label === 'name') $name = $val;
            if ($label === 'email') $email = $val;
        }
    }

    $to = 'genjiserizawa333@gmail.com';
    $subject = 'Form Sub from ' . $name;

    
    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    
    
    if ( @mail($to, $subject, $email_text, $headers) ) {
        echo "<p style='color: green;'>Message Sent!</p>";
    } 
} 
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Email Form</title>
		<meta name="author" value="Joe Casabona" />
		<link rel="stylesheet" href="style.css" />
	</head>
	<body>
		<main>
			<?php 
				if ( isset( $_POST['submit'] ) ) {
					process_form();
				}
			?>
			<form name="contact" method="POST">
				<div>
					<label for="name">Name:</label>
					<input type="text" name="name" placeholder="What's Your Name?" />
				</div>
				<div>
					<label for="email">Email:</label>
					<input type="email" name="email" placeholder="What's Your Email?" />
				</div>
				<div>
					<label for="message">Your Message:</label>
					<textarea name="message"></textarea>
				</div>
				<div><input type="submit" name="submit" value="Send Message" /></div>
			</form>	
		</main>
	</body>
</html>