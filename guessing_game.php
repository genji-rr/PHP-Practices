<?php
function generate_number() {
    
    if ( ! isset( $_COOKIE['guess_this'] ) ) {
        
        setcookie( 'guess_this', rand(0, 100), time() + 3600 );
       
        header("Refresh:0");
        exit;
    }
} 

function check_guess() {
    if ( $_COOKIE['guess_this'] == $_POST['guess'] ) {
        
        setcookie( 'guess_this', '', time() - 3600 );
        return 'correct';
    } else if ( $_COOKIE['guess_this'] > $_POST['guess'] ) {
        return 'higher';
    }

    return 'lower';
}


$guessed = ''; 


if ( isset( $_POST['guess'] ) && isset( $_COOKIE['guess_this'] ) ) {
    $guessed = check_guess();
}

generate_number(); 

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Guess a Number!</title>
        <meta name="author" content="Joe Casabona" />
        <style>
            body { font-family: sans-serif; text-align: center; padding-top: 50px; }
            main { max-width: 400px; margin: 0 auto; padding: 20px; border: 1px solid #ccc; border-radius: 10px; }
            h3 { color: green; }
            .hint { font-weight: bold; color: #d9534f; }
        </style>
    </head>
    <body>
        <main>
            <?php 
                
                switch ($guessed) {
                    case 'correct':
                        echo '<h3>You Guessed right! Congrats!</h3>';
                        echo '<p><a href="'. $_SERVER['PHP_SELF'] . '">Play again?</a></p>';
                        break;
                    case 'higher':
                        echo '<p class="hint">Higher!</p>';
                        break;
                    case 'lower':
                        echo '<p class="hint">Lower!</p>';
                        break;
                }

                
                if ( 'correct' !== $guessed ) :
            ?>
            <form name="guess" method="POST">
                <p>Guess a number between 0 and 100</p>
                <input type="number" name="guess" min="0" max="100" placeholder="Enter your guess" required />
                <input type="submit" name="submit" value="Make Your Guess!" />
            </form> 
            <?php endif; ?>
        </main>
    </body>
</html>