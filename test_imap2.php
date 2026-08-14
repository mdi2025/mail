<?php
require 'vendor/autoload.php';
$cm = new \Webklex\PHPIMAP\ClientManager(['accounts' => ['default' => ['host' => 'imap.gmail.com', 'port' => 993, 'encryption' => 'ssl', 'validate_cert' => true, 'username' => 'mdi2025018@gmail.com', 'password' => 'zjhr wzxm wjlp iqwm']]]);
$client = $cm->account('default');
echo "Connecting...\n";
$client->connect();
echo "Connected! Getting folder...\n";
$inbox = $client->getFolder('INBOX');
echo "Getting messages...\n";
$messages = $inbox->query()->limit(15, 0)->get();
echo "Got " . count($messages) . " messages!\n";
