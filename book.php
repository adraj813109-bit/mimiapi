<?php
// api/books.php
header('Content-Type: application/json');

$books = [
    ['id' => 1, 'title' => 'The Midnight Library', 'genre' => 'fantasy', 'author' => 'Matt Haig'],
    ['id' => 2, 'title' => 'Educated', 'genre' => 'memoir', 'author' => 'Tara Westover'],
    ['id' => 3, 'title' => 'The Thursday Murder Club', 'genre' => 'mystery', 'author' => 'Richard Osman'],
    ['id' => 4, 'title' => 'Dune', 'genre' => 'sci-fi', 'author' => 'Frank Herbert'],
    ['id' => 5, 'title' => 'Verity', 'genre' => 'thriller', 'author' => 'Colleen Hoover'],
];

echo json_encode([
    'success' => true,
    'message' => 'Here are all available books',
    'data' => $books
]);
?>