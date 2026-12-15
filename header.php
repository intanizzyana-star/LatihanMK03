<?php
declare(strict_types=1);

$pageTitle = isset($pageTitle) && is_string($pageTitle) ? $pageTitle : 'DFP40443 Lab 3';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?></title>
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
