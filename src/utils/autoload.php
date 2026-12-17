<?php

$controladores = glob(CONTROLLERS . '/*.php');
$models = glob(MODELS . '/*.php');
require 'src/models/EntityModel.php';//cargue primero el entity 

foreach ($controladores as $c) {
    require_once($c);
}

foreach ($models as $m) {
    require_once($m);
}