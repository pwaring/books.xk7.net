<?php

declare(strict_types=1);

use Twig\Environment;
use Twig\Extra\Intl\IntlExtension;
use Twig\Loader\FilesystemLoader;

error_reporting(E_ALL);
ini_set('display_errors', '1');

set_error_handler(
    function ($severity, $message, $file, $line) {
        throw new \ErrorException($message, $severity, $severity, $file, $line);
    }
);

require_once __DIR__ . '/vendor/autoload.php';

$dsn = 'sqlite:' . __DIR__ . '/books.db';
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];
$db = new PDO($dsn, null, null, $options);

$loader = new FilesystemLoader(__DIR__ . '/templates/');
$twig = new Environment(
    $loader,
    [
        'cache' => false,
        'strict_variables' => true,
    ]
);
$twig->addExtension(new IntlExtension());

$sources = [
    'personal' => 'Personal choice',
    'book_club_mcrsf' => 'Book club (Manchester Sci-fi)',
    'book_club_pabc' => 'Book club (Manchester Post Apocalyptic)',
    'work_insurance' => 'Work (Insurance)',
    'book_club_buc' => 'Book club (Bury Unitarian Church)',
    'book_club_walking' => 'Book club (Walking)',
    'present' => 'Present',
    'work' => 'Work',
];
$twig->addGlobal('sources', $sources);
