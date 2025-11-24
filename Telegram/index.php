<?php

require 'VkApi.php';
require 'GoogleApi.php';
require 'TelegramApi.php';

$my_vk_chat_id = 'X';
$my_tg_chat_id = 'X';

//поток из вк
$event = json_decode(file_get_contents('php://input'), true);

$VkApi = new VkApi();

if ($VkApi->querymanager($event['type'])) {

  $object = $event['object'];

  //сообщение от лички или чата
  if (!empty($object['user_id'])) {

    $message = $object['body'];
    $to = $object['user_id'];

  } elseif (!empty($object['peer_id'])) {

    $message = $object['text'];
    $to = $object['peer_id'];

  } else {
    exit;
  }

  $GoogleApi = new GoogleApi();

  $ru_en = $GoogleApi->translate($message);

  $en_ru = $GoogleApi->translate($ru_en, 'en', 'ru');

  //посылаем откуда прилетело
  $VkApi->send_message($to, $message);

  //посылаем в личку
  $VkApi->send_message($my_vk_chat_id, $message);

  echo('ok');

  $event = json_decode(file_get_contents('php://input'), true);
  $TelegramApi = new TelegramApi();

  $TelegramApi->send_message('sendMessage', [
    'chat_id' => $my_tg_chat_id,
    'text' => $en_ru . "\n\n" . $ru_en,]);
}