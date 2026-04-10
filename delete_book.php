<?php
include 'config.php';

$id = $_GET['id'];

$booksCollection->deleteOne([
    '_id' => new MongoDB\BSON\ObjectId($id)
]);

header("Location: index.php");
?>