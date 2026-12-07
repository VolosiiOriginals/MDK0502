<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Практическая работа №6 Функции</title>
</head>
<body>
    <h2>Задание1</h2>
    <?php
    $nums1 = [0, 4, 5, 6]

    ?>
    <h2>Задание2</h2>
    <?php
    $nums2 = [1, 2, 3];
    $summa2 = array_sum($nums2);
    echo 'сумма всех чисел массива - ', $summa2 ;
    ?>
    <h2>Задание3</h2>
    <?php
    $nums3 = [1, 6, 3, 5];
 
 
    ?>
    <h2>Задание4</h2>
    <?php
    $array = [4, 0, 7, 0, 1, 9, 0];
    $zI = [];

    foreach ($array as $index => $value) {
    if ($value === 0) {
        $zI[] = $index;
    }
}

    print_r($zI); 
    ?>
    <h2>Задание5</h2>
    <?php
    $nums5 = [4, 0, -2, 0, 7, 15];
    $rez = array_values(array_filter($nums5, fn($x) => $x != 0));
    print_r($rez);
    ?> 
    <h2>Задание6</h2>
    <?php
    $nums6 = [4, 2, 3, 1, 0];
    $rnums = array_values($nums6);
    print_r($rnums);
    ?>
    <h2>Задание7</h2>
    <?php
    $nums7 = [3, 5, 45, 4, 2, 1];
    $all = count($nums7);
    ?>
    <h2>Задание8</h2>
    <?php
    $nums8 = [1.5, -2, 5, 43];
    ?>
</body>
</html>

<?php

