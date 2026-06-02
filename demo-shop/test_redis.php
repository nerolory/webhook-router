<?php
$t = microtime(true);
$r = new Redis();
$r->connect('redis', 6379);
$r->ping();
echo "REDIS: " . round((microtime(true) - $t) * 1000) . "ms\n";
