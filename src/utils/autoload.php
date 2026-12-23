<?php

$models = glob(MODELS . '/*.php');
$controladores = glob(CONTROLLERS . '/*.php');

// 1. Cargar primero la clase padre
require_once MODELS . '/EntityModel.php';

// 2. Cargar los modelos
foreach ($models as $m) {
    if (basename($m) !== 'EntityModel.php') {
        require_once $m;
    }
}

// 3. Cargar los controladores
foreach ($controladores as $c) {
    require_once $c;
}