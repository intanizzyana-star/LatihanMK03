<?php
declare(strict_types=1);

use function Dfp40443\h;

$pageTitle = isset($pageTitle) && is_string($pageTitle) ? $pageTitle : 'DFP40443 Lab 3';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" defer></script>
    <style>
        body { max-width: 42rem; margin: 3rem auto; padding: 0 1rem; font: 1rem/1.5 system-ui, sans-serif; color: #172033; }
        main { padding: 1.5rem; border: 1px solid #dce3ed; border-radius: .75rem; }
        form { display: grid; gap: .75rem; }
        input, button { padding: .65rem; font: inherit; }
        button { cursor: pointer; }
        .error { color: #a11b1b; }
        .notice { color: #694a00; }
    </style>
</head>
<body>
