# Бот VK и Telegram

- 1 часть - бот VK в чате
- 2 часть - переводчик на базе Google API Translate
- 3 часть - отправка сообщений в Telegram

## Бот VK

- Создать сообщество https://vk.com/clubX
- Управление -> работа с api -> создать ключ X
- Управление -> работа с api -> callback api: адрес сервера http://XX.XX.XX.XX/index.php, секретный ключ X

## Бот Telegram

- Зайти в бота @BotFather
- Создать бота командой /newbot: задать имя "Name", ник "nameBot"
- Урл бота https://t.me/nameBot
- Получить токен X:X
- Привязать или отвязать бота от обработчика
    - https://api.telegram.org/botTOKEN/setWebhook?url=https://domain.com/file.php
    - https://api.telegram.org/botTOKEN/deleteWebhook?url=https://domain.com/file.php

- Добавить в канал бота как администратора
- Постить в канал по имени канала @namechannel

## Демо

![Бот VK и Telegram](https://raw.githubusercontent.com/allexgalbert/workflow/main/Telegram/1.png "Бот VK и Telegram")