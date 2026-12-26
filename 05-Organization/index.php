<?php
    $title = "Project organization";

?>
<?php require_once 'functions.php';  ?>
<?php require_once 'inc/header.php'; ?>
<?php include_once 'functions/arrays.php';?>
<?php include_once 'functions/arrays2.php';?>
    <h1><?=$title?></h1>
    <?php hello();?>
    <?=__DIR__?>
    <?php
    print_array();
    print_array2();
    ?>
<?php include_once 'inc/footer.php'; ?>