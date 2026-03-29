<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DJ Management</title>
    <link rel="stylesheet" href="ui.css">
    <style>
        .site-header {
            position: sticky;
            top: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 22px;
            background: rgba(8, 19, 31, 0.82);
            border-bottom: 1px solid rgba(29, 227, 207, 0.22);
            backdrop-filter: blur(10px);
        }

        .brand {
            font-family: 'Sora', 'Space Grotesk', sans-serif;
            font-weight: 700;
            color: var(--accent);
            text-decoration: none;
            letter-spacing: 0.4px;
        }

        .site-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .site-nav a {
            color: var(--text-soft);
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid transparent;
            transition: all 0.2s ease;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .site-nav a:hover {
            color: var(--text-main);
            border-color: var(--stroke);
            background: rgba(29, 227, 207, 0.08);
        }

        .site-main {
            width: min(1200px, 94%);
            margin: 0 auto;
        }

        @media (max-width: 700px) {
            .site-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .site-nav {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <a class="brand" href="index.php">DJ Management</a>
        <nav class="site-nav">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="book-dj.php">Book DJ</a>
            <a href="my-bookings.php">My Bookings</a>
            <a href="feedback.php">Feedback</a>
            <a href="contact.php">Contact</a>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </nav>
    </header>
    <main class="site-main">
