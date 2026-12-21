<?php
$ctx = stream_context_create(['http'=>[
    'header'=>"Host: delicosa.com.eg\r\nX-Forwarded-Proto: https\r\n",
    'timeout'=>7, 'follow_location'=>0
]]);
$html = file_get_contents('http://127.0.0.1/', false, $ctx);
exit($html && str_contains($html, 'id="bun"') && str_contains($html, '</html>') ? 0 : 1);
