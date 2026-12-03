<?php
require 'vendor/autoload.php';
$cm = new \Webklex\PHPIMAP\ClientManager(['accounts' => ['default' => ['host' => 'imap.gmail.com', 'port' => 993, 'encryption' => 'ssl', 'validate_cert' => true, 'username' => 'mdi2025018@gmail.com', 'password' => 'zjhr wzxm wjlp iqwm']]]);
$client = $cm->account('default');
$client->connect();
$inbox = $client->getFolder('INBOX');
$messages = $inbox->query()->all()->limit(15)->get();
echo "Got " . count($messages) . " messages!\n";
