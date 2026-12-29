<?php
    include_once 'Chessboard/functions.php';
    include_once 'TrianglePascal/functions.php';
?>
<!DOCTYPE html>

<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="Chessboard/style.css"/>
    <link rel="stylesheet" href="TrianglePascal/style.css"/>
    <title></title>
</head>
<body>
    <?php 
        create_chessboard();
        echo '<br><br>';
        create_triangle_pascal();
    ?>
</body>
</html>