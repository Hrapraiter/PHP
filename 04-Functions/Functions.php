<?php
    $title = "Функции";

    if(true)$variable = 123;

    for($i = 0;$i < 7;$i++);
    /*
    function add_ref(int &$a ,int &$b)
    {
        $a*=10;
        $b*=10;
        $sum = $a + $b;
        return $sum;
    }
    function add (int $a ,int $b):int{ return add_ref($a , $b); }
    */
    function sum(...$numbers):int | float
    {
        $sum = 0;
        for($i = 0; $i < count($numbers);$i++)
        {
            $sum+=$numbers[$i];
        }
        return $sum;
    }
    function add_ref(&$a ,&$b)
    {
        $a*=10;
        $b*=10;
        $sum = $a + $b;
        return $sum;
    }
    function add ($a ,$b) { return add_ref($a , $b);}


    function cat($left , $right , $delimeter = ''):String
    {
        static $last_delimeter = '';
        if($delimeter != '')$last_delimeter = $delimeter;
        return $left .$last_delimeter . $right;
    }
    
    function print_value($value):void
    {
        echo $value . '<br>';
    }
    function Factorial(int $n):int
    {
        return n < 0 ? 0 : $n <= 1 ? 1 : $n * Factorial($n-1);
    }
?>

<!DOCTYPE html>

<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <title><?=$title?></title>
</head>
<body>
    <h2>
        <?php
            
            $a = 2.77;
            $b = 3.14156;
            print_value($variable);
            print_value(add((int)$a ,(int)$b));
            print_value('Core-i'. $i);
            print_value($b);
            print_value($a);
            //print_value(cat(right:'Hello', left:'World' , delimeter:','));

            echo cat('Hello', 'World' , '+') . '<br>';
            echo cat('Привет' , 'Мир') . '<br>';
            echo cat('Hello', 'World' , '-') . '<br>';
            echo cat('Привет' , 'Мир') . '<br>';
            
            $str = "String:\t";
            $str .= cat('Hello' , 'World');
            $str .= add($a , $b);
            print_value($str);
            $number = 5;
            $number .= cat('Hello' , 'World');
            echo $number . '<br>';
            echo '<hr>';
            echo sum(3 , 5 ,8 ,13 ,21) . '<br>';
        ?>
        <pre>
        <br>
        <?php
            echo '<br>';
            echo 'n : ' . Factorial(5) . '<br>';
            var_dump($_ENV);
        ?>
        </pre>
        
    </h2>
</body>
</html>
