<?php $r = $GLOBALS["resumenIngresos"]; ?>

<h2>📊 Informe de Ingresos Totales</h2>

<div class="cards-container">

    <div class="card-info card-1">
        <h3>💰 Ingresos Totales</h3>
        <p class="card-number">
            $<?= number_format($r["ingresos"], 0, ",", ".") ?>
        </p>
    </div>

    <div class="card-info card-2">
        <h3>🚗 Autos Vendidos</h3>
        <p class="card-number"><?= $r["autosVendidos"] ?></p>
    </div>

    <div class="card-info card-3">
        <h3>🛒 Compras este Mes</h3>
        <p class="card-number"><?= $r["comprasMes"] ?></p>
    </div>

    <div class="card-info card-4">
        <h3>📉 Autos sin Vender</h3>
        <p class="card-number"><?= $r["sinVender"] ?></p>
    </div>

</div>
