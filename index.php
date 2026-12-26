<?php
require_once __DIR__ . '/Mathcelebrity.php';

$api = new MathCelebrityAPI("YOUR_API_KEY");

$result = $api->solve("2x + 5 = 15");

print_r($result);
