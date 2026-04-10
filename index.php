<?php include 'config.php'; ?>

<h2>Library Dashboard</h2>

<h3>Add Book</h3>
<form action="add_book.php" method="POST">
    Name: <input type="text" name="name" required>
    Author: <input type="text" name="author" required>
    <button type="submit">Add</button>
</form>

<h3>Books List</h3>

<?php
$books = $booksCollection->find();

foreach ($books as $book) {
    echo $book['name'] . " - " . $book['author'];

    echo " 
    <a href='delete_book.php?id=".$book['_id']."'>Delete</a>
    <a href='update_book.php?id=".$book['_id']."'>Update</a>
    <br>";
}
?>

<hr>

<h3>Add Publisher</h3>
<form action="publishers.php" method="POST">
    Name: <input type="text" name="publisher" required>
    <button type="submit">Add</button>
</form>

<h3>Publishers List</h3>

<?php
$publishers = $publisherCollection->find();

foreach ($publishers as $pub) {
    echo $pub['name'];

    echo " 
    <a href='publishers.php?delete=".$pub['_id']."'>Delete</a>
    <br>";
}
?>