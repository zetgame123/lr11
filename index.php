<?php
date_default_timezone_set('Europe/Moscow');

// Обработка GET-параметров
$has_html_type = isset($_GET['html_type']) && ($_GET['html_type'] === 'TABLE' || $_GET['html_type'] === 'DIV');
$html_type = $has_html_type ? $_GET['html_type'] : null;

$has_content = isset($_GET['content']) && ctype_digit((string)$_GET['content']) && (int)$_GET['content'] >= 2 && (int)$_GET['content'] <= 9;
$content = $has_content ? (int)$_GET['content'] : null;

// Преобразует однозначную цифру (2..9) в ссылку на таблицу умножения, сбрасывая html_type
function outNumAsLink($x) {
    if ($x >= 2 && $x <= 9) {
        return '<a href="?content=' . $x . '">' . $x . '</a>';
    }
    return (string)$x;
}

// Выводит один столбец таблицы умножения на $n
function outRow($n) {
    for ($i = 2; $i <= 9; $i++) {
        echo outNumAsLink($n) . ' &times; ' . outNumAsLink($i) . ' = ' . outNumAsLink($n * $i);
        if ($i < 9) {
            echo '<br>';
        }
    }
}

// Вывод таблицы умножения в табличной верстке (TABLE)
function outTableForm($content) {
    if ($content === null) {
        echo '<table class="tt-table">';
        for ($i = 2; $i <= 9; $i++) {
            echo '<tr>';
            for ($n = 2; $n <= 9; $n++) {
                echo '<td class="ttRow">' . outNumAsLink($n) . ' &times; ' . outNumAsLink($i) . ' = ' . outNumAsLink($n * $i) . '</td>';
            }
            echo '</tr>';
        }
        echo '</table>';
    } else {
        echo '<table class="tt-table single-mode">';
        for ($i = 2; $i <= 9; $i++) {
            echo '<tr><td class="ttSingleRow">' . outNumAsLink($content) . ' &times; ' . outNumAsLink($i) . ' = ' . outNumAsLink($content * $i) . '</td></tr>';
        }
        echo '</table>';
    }
}

// Вывод таблицы умножения в блочной верстке (DIV)
function outDivForm($content) {
    if ($content === null) {
        echo '<div class="tt-div">';
        for ($i = 2; $i <= 9; $i++) {
            echo '<div class="ttRow">';
            outRow($i);
            echo '</div>';
        }
        echo '</div>';
    } else {
        echo '<div class="tt-div single-mode">';
        echo '<div class="ttSingleRow">';
        outRow($content);
        echo '</div>';
        echo '</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Таблица умножения — Лабораторная работа №11</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="header-title">
            <h1>Таблица умножения</h1>
            <p>Сбоев Никита Евгеньевич | Группа 251-361 | Лабораторная работа №11</p>
        </div>

        <nav id="main_menu">
            <?php
            $content_suffix = $has_content ? '&amp;content=' . $content : '';

            echo '<a href="?html_type=TABLE' . $content_suffix . '"';
            if ($html_type === 'TABLE') {
                echo ' class="selected"';
            }
            echo '>Табличная верстка</a>';

            echo '<a href="?html_type=DIV' . $content_suffix . '"';
            if ($html_type === 'DIV') {
                echo ' class="selected"';
            }
            echo '>Блочная верстка</a>';
            ?>
        </nav>
    </header>

    <div class="page-body">
        <aside id="product_menu">
            <?php
            $all_href = $has_html_type ? '?html_type=' . $html_type : 'index.php';
            echo '<a href="' . $all_href . '"';
            if (!$has_content) {
                echo ' class="selected"';
            }
            echo '>Всё</a>';

            for ($i = 2; $i <= 9; $i++) {
                $item_href = '?content=' . $i . ($has_html_type ? '&amp;html_type=' . $html_type : '');
                echo '<a href="' . $item_href . '"';
                if ($content === $i) {
                    echo ' class="selected"';
                }
                echo '>' . $i . '</a>';
            }
            ?>
        </aside>

        <main>
            <?php
            if (!$has_html_type || $html_type === 'TABLE') {
                outTableForm($content);
            } else {
                outDivForm($content);
            }
            ?>
        </main>
    </div>

    <footer>
        <?php
        $info = (!$has_html_type || $html_type === 'TABLE')
            ? 'Табличная верстка. '
            : 'Блочная верстка. ';

        $info .= ($content === null)
            ? 'Таблица умножения полностью. '
            : 'Таблица умножения на ' . $content . '. ';

        echo $info . date('d.m.Y H:i:s');
        ?>
    </footer>
</body>
</html>
