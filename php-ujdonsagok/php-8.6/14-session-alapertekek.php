<?php

// php.ini nélkül futtasd: php -n 14-session-alapertekek.php
foreach (['session.use_strict_mode', 'session.cookie_httponly', 'session.cookie_samesite'] as $key) {
    printf("%s = %s\n", $key, var_export(ini_get($key), true));
}
