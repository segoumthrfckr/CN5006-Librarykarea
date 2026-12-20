<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/dashboard_view.php';
require_user(LIBRARIAN_ROLE, '../');
render_dashboard('Διαχείριση δανεισμών', '../', true);
