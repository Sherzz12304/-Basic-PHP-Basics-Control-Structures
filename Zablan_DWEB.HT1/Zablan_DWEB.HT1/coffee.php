<?php
$user = 'Ivy';
$greet = 'Hello';
if ($user) {
    $greet = 'Welcome back, ' . $user;
}
$product = 'Arabica Roast Beans';
$cost = 10;
$totals = [];
for ($i = 1; $i <= 15; $i++) {
    $subtotal = $cost * $i;
    $discount = ($cost / 100) * ($i * 4);
    $totals[$i] = $subtotal - $discount;
}
?>
<?php require 'includes/header.php'; ?>
    <p><?= $greet ?></p>
    <h2><?= $product ?> Discounts</h2>
    <table>
      <tr>
        <th>Packs</th>
        <th>Price</th>
      </tr>
      <?php foreach ($totals as $quantity => $price) { ?>
        <tr>
          <td><?= $quantity ?> pack<?= ($quantity === 1) ? '' : 's' ?></td>
          <td>$<?= $price ?></td>
        </tr>
      <?php } ?>
    </table>
<?php include 'includes/footer.php'; ?>
