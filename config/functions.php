./config/functions.php

<?php

function session_get($key, $default = '') {
    return htmlspecialchars($_SESSION[$key] ?? $default);
}
