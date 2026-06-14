<?php
declare(strict_types=1);

$webRoot = (gethostname() === 'server-hostname') ? '/path/on/the/server/was/a/sub/dir' : '/';

session_start();
session_unset();
session_destroy();
header('Location: ' . $webRoot);
