<?php
/**
 * @var $products
 * @var $response Response
 */

use Common\Response;

require_once "header.html";
?>

<?php foreach($products as $product): ?>

    <div> <?=$product['sku']?>  <?= $product['name']?>  <?= $product['price']?> <?= $product['type']?> <?= $product['attribute']?></div>

<?php endforeach; ?>

<?= $response->message() ?>