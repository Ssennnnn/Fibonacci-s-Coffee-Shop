<?php
$username = "Janssen";

$pagbati = "WELCOMEEEEEE, " . $username;

$offer = [
    "Coffee Prices",
    3,
    130,
    115
];

$reg_price = $offer[1] * $offer[2];

$offer_price = $offer[1] * $offer[3];

$saving = $reg_price - $offer_price;
?>

<?php require 'includes/header.php'; ?>

<main>
    <section class = "home">
        <h2>Welcome to Fibonacci's Coffee Shop!!!</h2>
        <h2><?php echo $pagbati; ?>!</h2>

        <div class = "saving-circle">
            Save P<?php echo $saving; ?>
        </div>

        <h2>MULTI-BUY SALE</h2>
        <P>
            Buy<?php echo $offer[1]; ?>
            Bundle of <?php echo $offer[0]; ?>
            for only P<?php echo $offer_price; ?>!
        </P>

        <p>
            Regular price: P<?php echo $reg_price; ?>
        </p>

        <p>
            Discounted price: Php<?php echo $offer_price; ?>
        </p>
    </section>
</main>

<?php include 'includes/footer.php'; ?>