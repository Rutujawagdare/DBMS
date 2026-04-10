<?php
require 'vendor/autoload.php';

$client = new MongoDB\Client("mongodb://localhost:27017");
$db = $client->library;

$booksCollection = $db->books;
$publisherCollection = $db->publishers;
?>