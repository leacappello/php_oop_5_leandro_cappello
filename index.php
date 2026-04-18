<?php

require 'class.php';

$cat1 = new Attualita();
$cat2 = new Sport();
$cat3 = new Gossip();
$cat4 = new Storia();

$cat1->getMyCategory();
$cat2->getMyCategory();
$cat3->getMyCategory();
$cat4->getMyCategory();

?>