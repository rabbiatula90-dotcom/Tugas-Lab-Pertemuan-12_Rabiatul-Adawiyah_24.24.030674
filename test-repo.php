<?php

require_once __DIR__ . '/repositories/BukuRepository.php';

$repo = new BukuRepository();
$semuaBuku = $repo->findAll();

echo "<pre>";
print_r($semuaBuku);
echo "</pre>";