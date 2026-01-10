<?php

declare(strict_types=1);

use Symfony\Component\HttpFoundation\Request;

require_once __DIR__ . '/../config.php';

$request = Request::createFromGlobals();

$books = [];

$title = $request->query->getString('title');
$source = $request->query->getString('source');

$whereClauses = [];
$placeholders = [];

if (strlen($title) > 0) {
    $whereClauses[] = "b.title LIKE '%' || :title || '%'";
    $placeholders['title'] = $title;
}

if (strlen($source) > 0) {
    if (isset($sources[$source])) {
        $whereClauses[] = "b.source = :source";
        $placeholders['source'] = $source;
    }
}

if (count($whereClauses) > 0) {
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
        'source' => $source,
    ]
);
