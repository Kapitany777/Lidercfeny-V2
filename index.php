<?php
include_once("include/inc_counter.php");

// Szamlalo novelese
TCounter::NewVisitor();

// Atiranyitas a nyitolapra
header("Location: start.php");
?>

