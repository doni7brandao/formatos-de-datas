<?php

$timezone = new DateTimeZone('America/Araguaina');

$dataPedido = $mostrar->date ?? 'now';
$dateTime = new DateTime($dataPedido, $timezone);

$patternGenerator = new IntlDatePatternGenerator('pt_BR');

/*
Skeleton:
d = dia
MMMM = mês por extenso
y = ano
HH = hora 24h
mm = minutos
*/
$pattern = $patternGenerator->getBestPattern("dMMMMyHHmm");

$formatter = new IntlDateFormatter(
    'pt_BR',
    IntlDateFormatter::FULL,
    IntlDateFormatter::NONE,
    $timezone,
    IntlDateFormatter::GREGORIAN,
    $pattern
);

echo $formatter->format($dateTime);

?>