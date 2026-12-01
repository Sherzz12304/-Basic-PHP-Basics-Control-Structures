<?php
$username = 'Ivy';
$pagbati = 'Hello, ' . $username;
$offer = [
    'Arabica Roast Beans',
    5,
    10,
    8,
];
$reg_price = $offer[1] * $offer[2];
$offer_price = $offer[1] * $offer[3];
$saving = $reg_price - $offer_price;
?>
<?php require 'includes/header.php'; ?>
    <h2>Multi-Buy Offer</h2>
    <div class="saving-circle">Save $<?= $saving ?></div>
    <p><?= $pagbati ?></p>
    <p>Buy <?= $offer[1] ?> packs of <?= $offer[0] ?> for $<?= $offer_price ?> (usual price $<?= $reg_price ?>)</p>
<?php include 'includes/footer.php'; ?>
