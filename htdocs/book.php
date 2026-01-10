<?php

declare(strict_types=1);

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

require_once __DIR__ . '/../config.php';

$request = Request::createFromGlobals();

$id = $request->query->getInt('id');

$book = null;

if ($id) {
    $sql = <<<SQL
        SELECT
            b.id,
            b.title,
            b.year_finished,
            b.source,
            b.stars,
            b.review,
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
            id = :id
    SQL;
    $sth = $db->prepare($sql);
    $sth->bindValue('id', $id, PDO::PARAM_INT);
    $sth->execute();

    $books = $sth->fetchAll();

    if (count($books) === 1) {
        $book = $books[0];
    }
}

if ($book !== null) {
    $twig->display(
        'book.twig',
        [
            'book' => $book,
            'sources' => $sources,
        ]
    );
} else {
    $response = new Response(
        'Book not found',
        Response::HTTP_NOT_FOUND
    );

    $response->send();
}
