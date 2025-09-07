<?php ?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width">
    <title>PHP CRUD Usuarios</title>
    <style>
        body {
            font-family: system-ui, Segoe UI, Roboto, Arial, sans-serif;
            margin: 40px;
            max-width: 900px
        }

        a {
            color: #0a58ca;
            text-decoration: none
        }

        a:hover {
            text-decoration: underline
        }

        table {
            border-collapse: collapse;
            width: 100%
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px
        }

        th {
            background: #f7f7f7;
            text-align: left
        }

        .btn {
            display: inline-block;
            padding: 8px 12px;
            border: 1px solid #0a58ca;
            border-radius: 6px
        }

        .btn-primary {
            background: #0a58ca;
            color: #fff
        }

        .btn-danger {
            border-color: #dc3545;
            color: #dc3545
        }

        .btn-danger:hover {
            background: #dc3545;
            color: #fff
        }

        .card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 16px;
            margin: 16px 0
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap
        }

        .notice {
            padding: 10px;
            border: 1px solid #d0e6cb;
            background: #eef8ea;
            border-radius: 8px
        }

        .error {
            padding: 10px;
            border: 1px solid #f5c2c7;
            background: #f8d7da;
            border-radius: 8px
        }

        nav.breadcrumb {
            margin-bottom: 16px;
            font-size: 14px;
            color: #666
        }
    </style>
</head>

<body>
    <nav class="breadcrumb"><a href="/index.php">Inicio</a> » <a href="/users/">Usuarios</a></nav>