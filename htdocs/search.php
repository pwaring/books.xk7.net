<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';

$books = [];

$title = $_GET['title'] ?? '';

$whereClauses = [];
$placeholders = [];

if (strlen($title) > 0) {
    $whereClauses[] = "b.title LIKE '%' || :title || '%'";
    $placeholders['title'] = $title;
}

if (count($whereClauses) > 0) {
    $sql = <<<SQL
        SELECT
            b.title,
            b.year_finished,
            b.stars,
            (
                SELECT
                    GROUP_CONCAT(a.name, ', ')
                FROM
                    authors a
                INNER JOIN book_authors ba ON ba.author_id = a.id AND ba.book_id = b.id
            ) AS author_names
        FROM
            books b
        WHERE

    SQL;
    $sql .= implode(' AND ', $whereClauses);
    $sth = $db->prepare($sql);
    $sth->execute($placeholders);
    $books = $sth->fetchAll();
}

$twig->display(
    'search.twig',
    [
        'books' => $books,
        'title' => $title,
    ]
);
