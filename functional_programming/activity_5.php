<?php

$start = new DateTimeImmutable("2025-01-01");
$end = $start->modify("+1 day");



echo "[Terminal Output]\n";
echo "\$start = " . $start->format("Y-m-d") . "\n";
echo "\$end = " . $end->format("Y-m-d") . "\n";

?>
