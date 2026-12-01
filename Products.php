<?php
$user = "Janssen";

$greet = "Hello";

if ($user) {
    $greet = "Hello " . $user;
}

$product = "Coffee";

$cost = 10;

$totals = [];

for ($counter = 1; $counter <= 15; $counter++){
    $subtotal = $cost * $counter;
    $discount = ($cost / 100) * ($counter * 4);
    $totals[$counter] = $subtotal - $discount;
}
?>

<?php require 'includes/header.php'; ?>

<main>
    <section class = "products">
        <h1><?php echo $greet; ?>!</h1>
        <h2><?php echo $product; ?> DISCOUNTS</h2>

        <table>
            <?php
            foreach ($totals as $quantity => $price){
            ?>

            <tr>
                <td>
                    <?php
                    echo $quantity . " cup";
                    echo ($quantity == 1) ? "" : "s";
                    ?>
                </td>

                <td>
                    P<?php echo number_format($price, 2); ?>
                </td>
            </tr>

            <?php
            }
            ?>
        </table>
    </section>
</main>
<?php include 'includes/footer.php'; ?>