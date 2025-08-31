<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>PHP — Конкатенация строки</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">

    <!-- Блок 1: Конкатенация строки -->
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h5 class="card-title text-center mb-3">Конкатенация строки</h5>
            <?php
            $name = "Alex"; // имя в переменной

            $message = "Hello! My name is '$name'";

            echo "<p class='text-center mb-0'>$message</p>";
            ?>
        </div>
    </div>

        <!-- Блок 2: Конкатенация строки с возрастом -->
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-body">
            <h5 class="card-title text-center mb-3">Конкатенация с именем и возрастом</h5>
            <?php
            $name = "Alex"; // имя
            $age  = 21;     // возраст

            $line1 = "Hello! My name is '$name'";
            $line2 = "I'm $age";

            echo "<p class='text-center mb-0'>$line1<br>$line2</p>";
            ?>
        </div>
    </div>

        <!-- Блок 3: Арифметические действия с форматированным выводом -->
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-body">
            <h5 class="card-title text-center mb-3">Арифметические действия</h5>
            <?php
            $a = 12; // первое число
            $b = 4;  // второе число

            echo "<p class='text-center mb-1'>'$a' + '$b' = " . ($a + $b) . "</p>";
            echo "<p class='text-center mb-1'>'$a' - '$b' = " . ($a - $b) . "</p>";
            echo "<p class='text-center mb-1'>'$a' * '$b' = " . ($a * $b) . "</p>";

            if ($b != 0) {
                echo "<p class='text-center mb-0'>'$a' / '$b' = " . ($a / $b) . "</p>";
            } else {
                echo "<p class='text-danger text-center mb-0'>Ошибка: деление на ноль</p>";
            }
            ?>
        </div>
    </div>

        <!-- Блок 4: Обмен двух чисел без третьей переменной -->
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-body">
            <h5 class="card-title text-center mb-3">Обмен значениями</h5>
            <?php
            $a = 7;
            $b = 15;

            echo "<p class='text-center mb-1'><strong>До обмена:</strong> a = $a, b = $b</p>";

            // Обмен значениями без третьей переменной
            $a = $a + $b;
            $b = $a - $b;
            $a = $a - $b;

            echo "<p class='text-center mb-0'><strong>После обмена:</strong> a = $a, b = $b</p>";
            ?>
        </div>
    </div>

        <!-- Блок 5: Форма с тремя типами вопросов (radio, checkbox, textarea) -->
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-body">
            <h5 class="card-title text-center mb-3">Мини-тест из 3 вопросов</h5>

            <?php
            // Обработка отправки формы
            $submitted = ($_SERVER['REQUEST_METHOD'] === 'POST');

            // --- Правильные ответы ---
            // a) один верный (radio): индекс правильного варианта
            $q1_correct = 'paris';

            // b) несколько верных (checkbox): набор правильных значений
            $q2_correct = ['5','7'];

            // Соберём результаты
            $results = [
                'q1' => null,
                'q2' => null,
                'q3' => null,
                'score' => 0,
                'max' => 2 // оцениваем только q1 и q2 (q3 — развернутый ответ, без автооценки)
            ];

            if ($submitted) {
                // Вопрос 1
                $q1 = $_POST['q1'] ?? null;
                $results['q1'] = $q1;
                if ($q1 === $q1_correct) {
                    $results['score']++;
                }

                // Вопрос 2
                $q2 = $_POST['q2'] ?? [];
                if (!is_array($q2)) $q2 = [];
                sort($q2);
                $results['q2'] = $q2;
                $q2_sorted_correct = $q2_correct;
                sort($q2_sorted_correct);
                if ($q2 === $q2_sorted_correct) {
                    $results['score']++;
                }

                // Вопрос 3
                $results['q3'] = trim($_POST['q3'] ?? '');
            }
            ?>

            <?php if ($submitted): ?>
                <div class="alert alert-info">
                    <div class="fw-semibold mb-1">Результаты:</div>
                    <ul class="mb-0">
                        <li>Вопрос 1 (один ответ): <?= ($results['q1'] === $q1_correct) ? '<span class="text-success">верно</span>' : '<span class="text-danger">неверно</span>' ?></li>
                        <li>Вопрос 2 (несколько ответов): <?= ($results['q2'] === $q2_correct) ? '<span class="text-success">верно</span>' : '<span class="text-danger">неверно</span>' ?></li>
                        <li>Вопрос 3 (развернутый ответ): <span class="text-muted">проверяется вручную</span></li>
                    </ul>
                    <div class="mt-2">Итог: <strong><?= $results['score'] ?>/<?= $results['max'] ?></strong></div>
                </div>
            <?php endif; ?>

            <form method="post" class="mx-auto" style="max-width: 720px;">
                <!-- a) 1 — вопрос с 4 вариантами ответа и только 1 из них правильный -->
                <fieldset class="mb-4">
                    <legend class="h6 mb-3">1) Столица Франции (выберите один вариант):</legend>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="q1" id="q1_paris" value="paris"
                            <?= ($submitted && ($results['q1'] === 'paris')) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="q1_paris">Париж</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="q1" id="q1_lyon" value="lyon"
                            <?= ($submitted && ($results['q1'] === 'lyon')) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="q1_lyon">Лион</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="q1" id="q1_marseille" value="marseille"
                            <?= ($submitted && ($results['q1'] === 'marseille')) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="q1_marseille">Марсель</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="q1" id="q1_nice" value="nice"
                            <?= ($submitted && ($results['q1'] === 'nice')) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="q1_nice">Ницца</label>
                    </div>
                </fieldset>

                <!-- b) 2 — вопрос с 4 вариантами ответа и может быть несколько правильных -->
                <fieldset class="mb-4">
                    <legend class="h6 mb-3">2) Выберите все простые числа (можно несколько):</legend>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="q2[]" id="q2_4" value="4"
                            <?= ($submitted && in_array('4', $results['q2'] ?? [], true)) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="q2_4">4</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="q2[]" id="q2_5" value="5"
                            <?= ($submitted && in_array('5', $results['q2'] ?? [], true)) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="q2_5">5</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="q2[]" id="q2_7" value="7"
                            <?= ($submitted && in_array('7', $results['q2'] ?? [], true)) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="q2_7">7</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="q2[]" id="q2_9" value="9"
                            <?= ($submitted && in_array('9', $results['q2'] ?? [], true)) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="q2_9">9</label>
                    </div>
                </fieldset>

                <!-- c) 3 — вопрос с развернутым ответом -->
                <fieldset class="mb-4">
                    <legend class="h6 mb-3">3) Коротко опишите, что такое HTTP:</legend>
                    <textarea name="q3" class="form-control" rows="4" placeholder="Ваш ответ..."><?= $submitted ? htmlspecialchars($results['q3'], ENT_QUOTES, 'UTF-8') : '' ?></textarea>
                </fieldset>

                <div class="d-grid gap-2 d-sm-flex justify-content-sm-end">
                    <button type="submit" class="btn btn-primary">Отправить ответы</button>
                    <a href="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-secondary">Сбросить</a>
                </div>
            </form>
        </div>
    </div>

        <!-- Блок 6: Вывод тега со стилями из переменных -->
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-body">
            <h5 class="card-title text-center mb-3">Тег со стилями из переменных</h5>
            <?php
            // Переменные
            $tag = "div";                 // имя тега
            $background_color = "lightblue";
            $color = "darkblue";
            $width = "300px";
            $height = "100px";

            // Строка со стилями
            $styles = "background-color: $background_color; color: $color; width: $width; height: $height; display:flex; align-items:center; justify-content:center; border-radius:8px;";

            // Формирование HTML-тега
            $output = "<$tag style=\"$styles\">Привет! Я тег &lt;$tag&gt;</$tag>";

            echo $output;
            ?>
        </div>
    </div>






</div>
</body>
</html>
