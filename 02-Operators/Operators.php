<?php 
    $title = "Операторы";

?>

<!DOCTYPE html>

<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <title><?=$title?></title>
</head>
<body>
    <h1><?=$title?></h1>
    <details>
        <summary>Арифмитические операторы</summary>
        <h2>+ , -, *, /, %, ** </h2>
        <?php
            $a = 2;
            $b = 3;

            echo "{$a} + {$b} = ".($a + $b); echo '<br>';
            echo "{$a} - {$b} = ".($a - $b); echo '<br>';
            echo "{$a} * {$b} = ".($a * $b); echo '<br>';
            echo "{$a} / {$b} = ".($a / $b); echo '<br>';
            echo "{$a} % {$b} = ".($a % $b); echo '<br>';
            echo "{$a} ** {$b} = ".($a ** $b); echo '<br>';

        ?>
    </details>
    
    <details>
        <summary>Операторы присваивания: =, +=, -=, *=, /=, %=, **=, .= </summary>
        Оператор присваивания (=) - переменной слева присваивает значение выражения справа.
        <?php
        $a += $b;  echo " +={$a}<br>";
        $a -= $b;  echo " -={$a}<br>";
        $a *= $b;  echo " *={$a}<br>";
        $a /= $b;  echo " /={$a}<br>";
        $a %= $b;  echo " %={$a}<br>";
        $a **= $b; echo "**={$a}<br>";

        $hello = "Hello";
        $world = "World";
        $hello .= $world;
        echo $hello . '<br>';

        ?>
    </details>

    <details>
        <summary> Операторы сравнения </summary>
        <pre>
        <br>
        ==      &#8213; равно    <br>
        !=,<>   &#8213; НЕ равно <br>
        ===     &#8213; сравнивает не только значения, но и типы данных;<br>
        !==     &#8213; сравнивает не только значения, но и типы данных;<br>
        >       &#8213; больше;<br>
        <       &#8213; меньше;<br>
        >=      &#8213; больше или равно;<br>
        <=      &#8213; меньше или равно;<br>
        </pre>
    </details>

    <details>
        <summary>Логические операторы</summary>
        <h2>&&, ||, !</h2>
    </details>

    <hr>
    <details>
        <summary>Цикл for</summary>
        <h1>Управляющие структуры</h1>
        
        <?php const ROWS = 3;?>
        
        <table>
        <thead>
            <tr>
                <?php
                for($i=1;$i<=ROWS;$i++)
                {
                    echo '<td>Столбик '.$i.'</td>';
                }
                ?>
            </tr>
        </thead>
        <tbody>
            <?php
                for($i=0;$i<10;$i++)
                {
                    echo '<tr>';
                    for($j = 1;$j <= ROWS;$j++)
                    {
                        echo '<td>';
                        echo $i*ROWS+$j;
                        echo '</td>';
                    }
                    echo '</tr>';
                }
            ?>
        </tbody>
        </table>

        <table>
        <thead>
            <tr>
                <?php for($i=1;$i<=ROWS;$i++):?>
                    <td>Столбик <?=$i?> </td>
                <?php endfor?>
            </tr>
        </thead>
        <tbody>
            <?php for($i=0;$i<10;$i++):?>
                <tr>
                <?php for($j = 1;$j <= ROWS;$j++):?>
                    <td><?=$i*ROWS+$j?></td>
                <?php endfor?>
                </tr>
            <?php endfor?>
        </tbody>
        </table>
        <?php for ($i = 0;$i < 7;$i++): ?>
           <h2>Control Structures <?=$i?></h2><br>
        <?php endfor ?> 
    </details>
</body>
</html>