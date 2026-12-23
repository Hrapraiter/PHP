<?php
    const MIN_RAND_VALUE = 0;
    const MAX_RAND_VALUE = 10;

    $title = "Массивы Домашняя Работа";

    function FillRand(int $arrLenght):array
    {
        if ($arrLenght <= 0)return [];
        $arr = [];
        for($i = 0; $i < $arrLenght;$i++)
        {
            $arr[] = rand(MIN_RAND_VALUE , MAX_RAND_VALUE);
        }
        return $arr;
    }
    function sum(array $arr):int
    {
        $sum = 0;
        foreach($arr as $elem)
        {
            $sum += $elem;
        }
        return $sum;
    }
    function median(array $arr)
    {
        return sum($arr) / count($arr);
    }
    function __min_max_unsafe(callable &$func,array &$arr)
    {
        if (count($arr) <= 0)return PHP_INT_MIN;
        $min_or_max = $arr[0];
        foreach($arr as $elem)
        {
            if($func($elem , $min_or_max))
            {
                $min_or_max = $elem;
            }
        }
        unset($func);
        unset($arr);
        return $min_or_max;
    }
    function min_unsafe(array $arr)
    {
        static $min_if = fn(&$elem , &$min):bool => $elem < $min;
        return __min_max_unsafe($min_if , $arr);
    }
    function max_unsafe(array $arr)
    {
        static $max_if = fn(&$elem , &$max):bool => $elem > $max;
        return __min_max_unsafe($max_if , $arr);
    }
    function quick_sort(array &$arr)
    {
        
        static $tmp = 0;
        static $swap = function(&$first , &$two) use (&$tmp)
        {
            $tmp = $first;
            $first = $two;
            $two = $tmp;
        };
        $arr_size = count($arr);
        if($arr_size < 2)return;

        $stack = [
            array(
                'left' => 0,
                'right' => $arr_size-1,
            )
        ];
        $stack_size = 1;
        while($stack_size > 0)
        {
            $key_last       = array_key_last($stack);
            $left           = (int)$stack[$key_last]['left'];
            $right          = (int)$stack[$key_last]['right'];
            $main_number    = $arr[$right];
            $mid            = $left-1;

            for($i = $left ; $i < $right; $i++)
            {
                if($main_number > $arr[$i])
                {
                    ++$mid;
                    $swap($arr[$i] , $arr[$mid]);
                }
            }
            
            $swap($arr[$mid+1] , $arr[$right]);
            if ($left < $mid)
            {
                $stack[] = array(
                    'left' => $left,
                    'right' => $mid,
                );
                //echo 'add stack left<br>';
            }
            if($mid+2 < $right)
            {
                $stack[] = array(
                    'left' => $mid+2,
                    'right' => $right,
                );
                //echo 'add stack right<br>';
            }
            unset($stack[$key_last]);
            $stack_size = count($stack);
        }
    }
    function Factorial(int $number)
    {
        $two = $number - 1;
        if($two <= 1)return $number;
        return $number * Factorial($two);
    }
    function Power(int | float $number , int $pow ): int | float
    {
        if ($pow == 0)return 1;
        if ($pow > 0)
        {
            if ($pow == 1)return $number;
            return $number * Power($number , $pow - 1);
        }
        else
        {
            $deliter = Power($number , abs($pow));
            return 1 / $deliter;
        }
    }
    
    function FibonacciL_helper(int $max ,int $prev = 0 ,int $now = 1):array
    {
        $next = $prev + $now;
        $prev = $now;
        $now = $next;

        $arr = [$next];

        if ($max == $next)return $arr;
        if ($max < $next)return [];
        return array_merge($arr , FibonacciL_helper($max , $prev , $now));
    }
    function FibonacciL(int $max):array
    {
        if($max == 1)return [0,1,1];
        if($max == 0)return [0];

        return array_merge([0,1] , FibonacciL_helper($max));
    }
    function FibonacciC_helper(int $count ,int $prev = 0,int $now = 1):array
    {
        $next = $prev + $now;
        $prev = $now;
        $now = $next;
        $arr = [$next];

        if($count == 1)return $arr;
        return array_merge($arr , FibonacciC_helper($count - 1 , $prev , $now));
    }
    function FibonacciC(int $count)
    {
        switch($count)
        {
            case 0 : return [];
            case 1 : return [0];
            case 2 : return [0,1];
        }
        return array_merge([0,1] , FibonacciC_helper($count-2));
    }
    function printLine(...$values)
    {
        $output = '';
        foreach($values as $value)
        {
            $output .= $value;
        }
        echo $output . '<br>';
    }
?>

<!DOCTYPE html>

<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <title>$title</title>
</head>
<body>
    <pre style="font-size:20px;">
        <br>
        <?php
            $test = FillRand(5);
            var_dump($test);

            printLine('<br>sum  : ' , sum($test));
            printLine('median   : ' , median($test));
            printLine('min      : ' , min_unsafe($test));
            printLine('max      : ' , max_unsafe($test));
            
            printLine();
            quick_sort($test);
            printLine('quick_sort : ');
            var_dump($test);

            printLine('Factorial  : ' , Factorial(20));
            printLine('Power      : ' , Power(3.25 , 3));
            printLine('<br>');
            printLine('FibonacciL : ');
            var_dump(FibonacciL(13));
            printLine('<br>');
            printLine('FibonacciC : ');
            var_dump(FibonacciC(8));
            //printLine('FibonacciL : ' , FibonacciL(21));
            //printLine('FibonacciC : ' , FibonacciC(5));

        ?>
    </pte>
</body>
</html>