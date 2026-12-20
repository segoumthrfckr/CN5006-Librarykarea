<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_token();
    $email = trim(field('email'));
    $password = field('password');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !$password) {
        $error = 'Συμπληρώστε έγκυρα στοιχεία.';
    } else {
        try {
            $stmt = db()->prepare(
                'SELECT user_id, username, password_hash, role_id FROM users WHERE email = ?'
            );
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password_hash'])
                && in_array((int) $user['role_id'], [MEMBER_ROLE, LIBRARIAN_ROLE], true)) {
                session_regenerate_id(true);
                $_SESSION = [
                    'user_id' => $user['user_id'],
                    'username' => $user['username'],
                    'role_id' => (int) $user['role_id'],
                ];
                header('Location: dashboard.php');
                exit;
            }
            $error = 'Λάθος email ή κωδικός πρόσβασης.';
        } catch (PDOException $ex) {
            $error = 'Αδυναμία σύνδεσης με τη βάση.';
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
                <h1>Σύνδεση</h1>
                <?php if(isset($_GET["registered"])): ?>
                <p>Η εγγραφή ολοκληρώθηκε. Συνδεθείτε.</p>
                <?php endif; ?>
                <p class="error" role="alert">
                    <?= e($error) ?>
                </p>
                <form method="post" data-validate>
                    <input type="hidden" name="csrf" value="<?= e(token()) ?>">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" maxlength="254" required autocomplete="email">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password" >
                    <p class="error js-error" role="alert">
                    </p>
                    <button class="button">Σύνδεση</button>
                </form>
                <p>
                    <a href="register.php">Δεν έχετε λογαριασμό; Εγγραφείτε</a>
                </p>
            </section>
        </main>
        <footer>© 2026 H δημοτική Βιβλιοθήκη του Καρέα</footer>
        <script src="js/script.js">
        </script>
    </body>
</html>
