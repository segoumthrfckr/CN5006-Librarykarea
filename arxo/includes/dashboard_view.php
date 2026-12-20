<?php
function render_dashboard(string $title, string $prefix = '', bool $placeholder = false): void
{
    $member = (int) $_SESSION['role_id'] === MEMBER_ROLE;
    $links = $member ? [
        'member/books.php' => 'Κατάλογος βιβλίων',
        'member/reservations.php' => 'Οι κρατήσεις μου',
        'member/loans.php' => 'Οι δανεισμοί μου',
    ] : [
        'librarian/manage_books.php' => 'Διαχείριση βιβλίων',
        'librarian/manage_reservations.php' => 'Διαχείριση κρατήσεων',
        'librarian/manage_loans.php' => 'Διαχείριση δανεισμών',
    ];
    ?>
    <!doctype html>
    <html lang="el">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title><?= e($title) ?></title>
            <link rel="stylesheet" href="<?= e($prefix) ?>css/style.css">
        </head>
        <body>
            <header>
                <nav class="wrap">
                    <a class="brand" href="<?= e($prefix) ?>index.html">H δημοτική Βιβλιοθήκη του Καρέα</a>
                    <span><?= $member ? 'Μέλος' : 'Βιβλιοθηκονόμος' ?></span>
                </nav>
            </header>
            <main class="wrap dashboard">
                <aside class="sidebar">
                    <?php foreach ($links as $url => $label): ?>
                        <a href="<?= e($prefix . $url) ?>"><?= e($label) ?></a>
                    <?php endforeach; ?>
                    <form method="post" action="<?= e($prefix) ?>logout.php">
                        <input type="hidden" name="csrf" value="<?= e(token()) ?>">
                        <button>Αποσύνδεση</button>
                    </form>
                </aside>
                <section class="panel">
                    <h1><?= e($title) ?></h1>
                    <?php if ($placeholder): ?>
                        <p>Δεν είναι ακόμα διαθέισμη ; ).</p>
                    <?php else: ?>
                        <p>Καλώς ήρθατε, <?= e($_SESSION['username']) ?>!</p>
                        <p>Επίλεξε μια λειτουργία από το μενού.</p>
                    <?php endif; ?>
                </section>
            </main>
            <footer>© 2026 H δημοτική Βιβλιοθήκη του Καρέα </footer>
        </body>
    </html>
    <?php
}
