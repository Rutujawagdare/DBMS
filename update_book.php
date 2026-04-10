<?php
include 'config.php';

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $booksCollection->updateOne(
        ['_id' => new MongoDB\BSON\ObjectId($id)],
        ['$set' => [
            'name' => $_POST['name'],
            'author' => $_POST['author']
        ]]
    );

    header("Location: index.php");
}

$book = $booksCollection->findOne([
    '_id' => new MongoDB\BSON\ObjectId($id)
]);
?>

<form method="POST">
    Name: <input type="text" name="name" value="<?php echo $book['name']; ?>">
    Author: <input type="text" name="author" value="<?php echo $book['author']; ?>">
    <button type="submit">Update</button>
</form>