<?php
$data = __DIR__ . '/data/report.txt';
$result = file_put_contents($data, "Готово\n");
if ($result === false) {
    fwrite(STDERR, "Запись не выполнена\n");
    exit(1);
}
echo "Записано {$result} байт\n";
echo file_get_contents($data);
