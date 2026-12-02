<?php
$title = 'Каталог товаров';
echo $title, "\n";
$quantity = 3;
$price = 250;
$total = $quantity * $price;
echo $total, "\n";
if ($total >= 500) {
    echo 'Сумма доступна для оформления', "\n";
}
for ($i = 1; $i <= 3; $i++) {
    echo "Позиция {$i}\n";
}
$products = ['Книга', 'Блокнот', 'Ручка'];
foreach ($products as $index => $product) {
    echo ($index + 1) . '. ' . $product . "\n";
}
$order = ['number' => 'A-104', 'quantity' => 3, 'price' => 250];
$order['total'] = $order['quantity'] * $order['price'];
echo $order['number'] . ': ' . $order['total'], "\n";
