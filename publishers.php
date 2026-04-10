<?php
include 'config.php';

// ADD
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $publisherCollection->insertOne([
        'name' => $_POST['publisher']
    ]);
}

// DELETE
if (isset($_GET['delete'])) {
    $publisherCollection->deleteOne([
        '_id' => new MongoDB\BSON\ObjectId($_GET['delete'])
    ]);
}

header("Location: index.php");
?>