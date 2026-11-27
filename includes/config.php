<?php
// Shared config para sa lahat ng pages (naka-require sa taas ng bawat .php page)

// URL ng Java Spring Boot backend. Pwede mong palitan gamit ang environment variable.
if (!defined('JAVA_BACKEND_URL')) {
    define('JAVA_BACKEND_URL', rtrim(getenv('JAVA_BACKEND_URL') ?: 'http://localhost:8080', '/'));
}

if (!defined('SITE_NAME')) {
    define('SITE_NAME', 'Ukay Ukay');
}
