<?php
    // Saída: 09/03/2026 às 10:09
    date_default_timezone_set('America/Araguaina');
    setlocale(LC_TIME, 'pt_BR.UTF-8');
    $dataRelatorio = $mostrar->date ?? 'now';
    $dateTime = strtotime($dataRelatorio);
    echo strftime('%d/%m/%Y às %H:%M', $dateTime);
?>