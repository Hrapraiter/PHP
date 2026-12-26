<?php
    $title = 'Массивы';


    function cmp($a , $b):int
    {
        if ($a==$b)return 0;
        return $a > $b ? 1 : -1;
    };
?>

<!DOCTYPE html>

<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <title><?=$title?></title>
</head>
<body>
    <h1><?=$title?></h1>
    <pre>
    <?php
        $arr1 = array(3,5,8,13,21,0, 1 , 1 , 2);
        echo '<br>';
        //var_dump($arr1);
        $arr1[] = 33;
        $arr1[] = 55;
        $arr1[] = 89;
        array_unshift($arr1, 144, 233 ,377);
        //array_unshift($arr1 , 0, 1 , 1 , 2);
        for($i = 0;$i < count($arr1);$i++)
        {
            echo $arr1[$i] . "\t";
        }
        echo '<br>';
        array_shift($arr1);
        for($i = 0;$i < count($arr1);$i++)
        {
            echo $arr1[$i] . "\t";
        }
        echo '<br>';
        $indexes = array_keys($arr1);
        foreach($indexes as $key)echo "{$key}\t";
        
        echo '<br>';
        
        echo '<br>';
        $arr2 = 
        [
            true,
            5,
            3.14,
            "Винни-Пух"
        ];
        //var_dump($arr2);
        unset($arr2[count($arr2)-1]);
        foreach($arr2 as $element)
        {
            echo "{$element} \t";
        }
        echo '<br>';
        echo '<hr>';
        $map1 = array
        (
            'Январь'    => 1,
            'Февраль'   => 2,
            'Март'      => 3,
            'Апрель'    => 4,
            'Май'       => 5,
        );
        //sort($arr1);
        uasort($arr1 , 'cmp');
        echo join("\t" , $arr1). '<br>';
        /*
        var_dump($map1);
        echo $map1['Май'];echo '<br>';
        echo array_key_exists("Май" , $map1) . '<br>';
        echo in_array(3 , $map1) . '<br>';
        var_dump(array_merge($arr1 , $map1));
        $i_arr_2 = 
        [
            [0, 1, 1, 2],
            [3, 5, 6, 13 ,21],
            [34, 55, 89],
            [144, 233, 377]
        ];
        echo '<br><br>for:<br>';
        for($i = 0; $i < count($i_arr_2);$i++)
        {
            for($j = 0; $j < count($i_arr_2[$i]);$j++)
            {
                echo $i_arr_2[$i][$j].'   ';
            }
            echo '<br>';

        }
        echo '<br><br>foreach:<br>';
        foreach($i_arr_2 as &$_arr)
        {
            foreach($_arr as $elem)
            {
                echo $elem.'    ';
            }
            echo '<br>';
        }
        unset($_arr);
        */
    ?>
    </pre>
</body>
</html>