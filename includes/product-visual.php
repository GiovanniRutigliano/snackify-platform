<?php
$beverage = in_array(strtolower($product['tipologia_prodotto']), ['beverage', 'bevanda', 'drink'], true);
?>
<div class="product-visual <?= $beverage ? 'product-visual-drink' : 'product-visual-snack' ?>" aria-hidden="true">
    <i class="fas <?= $beverage ? 'fa-bottle-water' : 'fa-cookie-bite' ?>"></i>
</div>
