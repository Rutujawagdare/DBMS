<?php
include 'config.php';

$booksCollection->insertOne([
    'name' => $_POST['name'],
    'author' => $_POST['author']
]);

header("Location: index.php");
?>