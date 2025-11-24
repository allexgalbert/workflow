<?php

require 'TelegramApi.php';

$TelegramApi = new TelegramApi();

$content = json_decode(file_get_contents('php://input'), true);

//мессага от юзера
if (isset($content['message'])) {
  $tgProfile = 'https://t.me/' . $content['message']['chat']['username'];
}

//мессага юзеру
$TelegramApi->send_message('sendMessage', [
  'chat_id' => $content['message']['chat']['id'],
  'text' => 'text',
]);

//команда
if (isset($content['message'])) {

  handle_command([
    'chat_id' => $content['message']['chat']['id'],
    'first_name' => $content['message']['chat']['first_name'],
    'last_name' => $content['message']['chat']['last_name'],
    'username' => $content['message']['chat']['username'],
    'command' => $content['message']['text'],
  ]);

}

//кнопка
if (isset($content['callback_query'])) {

  handle_button([
    'chat_id' => $content['callback_query']['message']['chat']['id'],
    'first_name' => $content['callback_query']['message']['chat']['first_name'],
    'last_name' => $content['callback_query']['message']['chat']['last_name'],
    'username' => $content['callback_query']['message']['chat']['username'],
    'button' => $content['callback_query']['data'],
  ]);

}

//обработка команд
function handle_command($options) {

  switch ($options['command']) {

    case '/command':
      $TelegramApi->send_message('sendMessage', [
        'chat_id' => $options['chat_id'],
        'text' => 'text',
        'reply_markup' => telegram_reply_markup(),
      ]);
      break;
  }

}

//обработка кнопок
function handle_button($options) {

  switch ($options['button']) {

    case 'button':
      $TelegramApi->send_message('sendMessage', [
        'chat_id' => $options['chat_id'],
        'text' => 'text',
        'reply_markup' => telegram_reply_markup(),
      ]);
      break;

  }

}

//кнопки
function telegram_reply_markup() {

  return json_encode([
    'inline_keyboard' => [
      [
        ['text' => 'button', 'callback_data' => 'button'],
      ]
    ]
  ]);

}