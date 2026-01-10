<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';

$sql = <<<SQL
    SELECT
        b.id,
        b.title,
        b.year_finished,
        b.fiction,
        b.source,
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
    ORDER BY id DESC
    LIMIT 10
SQL;

$sth = $db->prepare($sql);
$sth->execute();
$books = $sth->fetchAll();

$twig->display(
    'index.twig',
    [
        'books' => $books,
    ]
);
