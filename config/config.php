<?php
declare(strict_types=1);

define('APP_NAME', 'Student Management System');
define('APP_VERSION', '1.0.0');
define('BASE_URL', '/student-management-system');
define('UPLOAD_PATH', __DIR__ . '/../public/uploads');
define('MAX_UPLOAD_BYTES', 2 * 1024 * 1024);
define('SESSION_TIMEOUT_SECONDS', 1800);
define('APP_TIMEZONE', 'Africa/Lagos');

date_default_timezone_set(APP_TIMEZONE);

