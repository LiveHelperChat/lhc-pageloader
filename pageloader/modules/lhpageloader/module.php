<?php

$Module = array('name' => 'Page loader');

$ViewList = array();
$ViewList['settings'] = array(
    'params' => array(),
    'functions' => array('configure')
);

$FunctionList = array();
$FunctionList['configure'] = array('explain' => 'Configurare il loader di pagina');
