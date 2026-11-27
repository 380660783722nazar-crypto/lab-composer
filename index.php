<?php
require __DIR__ . '/vendor/autoload.php';

use LabComposer\Hello;
use LabComposer\TimeApp;
use LabComposer\MathApp;

echo '<meta charset="UTF-8">';

// --- Використання Hello ---
$hello = new Hello();
echo "<h2>Hello App</h2>";
echo "<p>" . $hello->say("Студент") . "</p>";
echo "<p>" . $hello->say("Викладач") . "</p>";

// --- Використання TimeApp ---
$time = new TimeApp();
echo "<h2>Time App</h2>";
echo "<p>Зараз: " . $time->now() . "</p>";

// --- Використання MathApp ---
$math = new MathApp();
echo "<h2>Math App</h2>";
echo "<p>Сума 5 + 7 = " . $math->sum(5, 7) . "</p>";

// Факторіал введеного числа (від 0 до 20)
$n = filter_input(INPUT_GET, 'n', FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 0, 'max_range' => 20]]);
if ($n === null) {
    $n = 5;
}
echo '<form method="get">Число: <input type="number" name="n" min="0" max="20" required> '
    . '<button>Обчислити факторіал</button></form>';
if ($n === false) {
    echo "<p>Введіть ціле число від 0 до 20.</p>";
} else {
    echo "<p>Факторіал $n = " . $math->factorial($n) . "</p>";
}
