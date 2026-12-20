<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/dashboard_view.php';
require_user(MEMBER_ROLE, '../');
render_dashboard('Κατάλογος βιβλίων', '../', true);
