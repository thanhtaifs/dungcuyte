<?php
header('Content-Type: text/plain; charset=utf-8');
header('X-Content-Type-Options: nosniff');
readfile(__DIR__ . '/robots.txt');
