<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_token();
    $username = trim(field('username'));
    $email = trim(field('email'));
    $password = field('password');
    $role = field('role');
    $code = field('registration_code');

    $roles = [
        'member' => [MEMBER_ROLE, 'MEMB2026'],
        'librarian' => [LIBRARIAN_ROLE, 'LIBR2026'],
    ];

    if (mb_strlen($username) < 3 || mb_strlen($username) > 50
        || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254
        || mb_strlen($password) < 8 || strlen($password) > 72
        || str_contains($password, "\0")) {
        $error = 'Μη έγκυρα στοιχεία εγγραφής.';
    } elseif (!isset($roles[$role]) || !hash_equals($roles[$role][1], $code)) {
        $error = 'Λάθος ρόλος ή ειδικός κωδικός.';
    } else {
        try {
            $stmt = db()->prepare(
                'INSERT INTO users (username, email, password_hash, role_id) VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([
                $username, $email, password_hash($password, PASSWORD_DEFAULT), $roles[$role][0]
            ]);
            header('Location: login.php?registered=1');
            exit;
        } catch (PDOException $ex) {
            $error = $ex->getCode() === '23000'
                ? 'Το email ή το username χρησιμοποιείται ήδη ή ο ρόλος δεν υπάρχει.'
                : 'Αδυναμία εγγραφής. Ελέγξτε τη σύνδεση και τη δομή της βάσης.';
        }
    }
}
?>
<!doctype html>
<html lang="el">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>H δημοτική Βιβλιοθήκη του Καρέα</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
        <header>
            <nav class="wrap">
                <a class="brand" href="index.html">H δημοτική Βιβλιοθήκη του Καρέα</a>
                <button type="button" class="toggle" aria-expanded="false" aria-controls="navlinks">Μενού</button>
                <div id="navlinks">
                    <a href="index.html">Αρχική</a>
                    <a href="index.html#about">Πληροφορίες</a>
                    <a href="login.php">Σύνδεση</a>
                    <a class="button" href="register.php">Εγγραφή</a>
                </div>
            </nav>
        </header>
        <main class="form-wrap">
            <section class="panel">
                <h1>Εγγραφή</h1>
                <p class="error" role="alert">
                    <?= e($error) ?>
                </p>
                <form method="post" data-validate>
                    <input type="hidden" name="csrf" value="<?= e(token()) ?>">
                    <label for="username">Username</label>
                    <input id="username" name="username" required minlength="3" maxlength="50" autocomplete="username">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" maxlength="254" required autocomplete="email">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password" >
                    <label for="role">Ρόλος</label>
                    <select id="role" name="role" required>
                        <option value="">Επιλέξτε ρόλο</option>
                        <option value="member">Μέλος</option>
                        <option value="librarian">Βιβλιοθηκονόμος</option>
                    </select>
                    <label for="registration_code">Ειδικός κωδικός εγγραφής</label>
                    <input id="registration_code" name="registration_code" type="password" required>
                    <p class="error js-error" role="alert">
                    </p>
                    <button class="button">Εγγραφή</button>
                </form>
                <p>
                    <a href="login.php">Έχετε λογαριασμό; Συνδεθείτε</a>
                </p>
            </section>
        </main>
        <footer>© 2026 H δημοτική Βιβλιοθήκη του Καρέα</footer>
        <script src="js/script.js">
        </script>
    </body>
</html>
