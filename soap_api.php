<?php
// SOAP API for admin authentication (no password required)
function verifyAdmin($username, $password) {
    if ($username === 'admin' && empty($password)) {
        return "AUTHORIZED";
    }
    return "DENIED";
}

$options = array('uri' => "http://localhost/myproject/");
$server = new SoapServer(null, $options);
$server->addFunction("verifyAdmin");
$server->handle();
?>