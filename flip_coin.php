<style>
    .coin{
        font-size: 50px;
        font-weight: bold;
        color: #333;
        text-align: center;
        margin-top: 20px;
        border: 2px solid #333;
        border-radius: 50%;
        
    }
</style>

<?php
function flip() {
    return ( 0 == rand(0,1)) ? 'Head' : 'Tails';

}

?>

<div class="coin">
    <?php echo flip(); ?>
</div>
