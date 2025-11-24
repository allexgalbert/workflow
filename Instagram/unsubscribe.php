<?php

namespace Facebook\WebDriver;

use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Facebook\WebDriver\WebDriverKeys;

require 'vendor/autoload.php';
require 'vendor/simple_html_dom.php';
require 'vendor/curl.php';
require 'vendor/db.php';

$db = new \Db();

$config = [
  'esc' => 3,
  'user' => '',
  'pass' => '',
  'url' => 'https://www.instagram.com/user/',
  'items' => 1000,
  'followers' => 1000, //подписчиков
  'following' => 1000, //подписки
];

$driver = RemoteWebDriver::create('http://localhost:4444/wd/hub', DesiredCapabilities::chrome(), 5000);

$sleep = 1;

try {
  $driver->get('https://www.instagram.com/accounts/login/');
} catch (\Exception $e) {

  echo $e->getMessage();
  $driver->quit();

  exit ('не открылся урл');
}

sleep($sleep);

try {

  $driver->findElement(WebDriverBy::cssSelector("input[name=username]"))->sendKeys($config['user']);
  $driver->findElement(WebDriverBy::cssSelector("input[name=password]"))->sendKeys($config['pass']);
  $driver->findElement(WebDriverBy::cssSelector('button._ah57t'))->click();

} catch (\Exception $e) {

  echo $e->getMessage();
  $driver->quit();

  exit ('неудачный логин');
}

sleep($sleep);

for ($i = 0; $i < $config['esc']; $i++) {

  try {
    $driver->getKeyboard()->sendKeys(WebDriverKeys::ESCAPE);
  } catch (\Exception $e) {
    continue;
  }

}

sleep($sleep);

$links = [];

foreach (
  [
    'following' => 'a._s53mj[href="/user/following/"]',
    'followers' => 'a._s53mj[href="/user/followers/"]',
  ] as $k => $v) {

  try {
    $driver->get($config['url']);
  } catch (\Exception $e) {

    echo $e->getMessage();
    $driver->quit();

    exit ('не открылся урл');
  }

  sleep($sleep);

  try {
    $driver->findElement(WebDriverBy::cssSelector($v))->click();
  } catch (\Exception $e) {

    echo $e->getMessage();
    $driver->quit();

    exit ('не сработал клик по кнопке "N подписчиков" или "Подписки N"');
  }

  sleep($sleep);

  try {

    $driver->findElement(WebDriverBy::cssSelector('div._4gt3b'))->click();
    $driver->findElement(WebDriverBy::cssSelector('div._4gt3b'))->click();

  } catch (\Exception $e) {

    echo $e->getMessage();
    $driver->quit();

    exit ('не сработал клик по телу списка');
  }

  sleep($sleep);

  for ($i = 0; $i < 10000; $i++) {

    try {
      $driver->getKeyboard()->sendKeys(WebDriverKeys::PAGE_DOWN);
    } catch (\Exception $e) {
      continue;
    }

    if (in_array($i, range(0, 10000, 500))) {
      sleep($sleep);
    }

  }

  sleep($sleep);

  try {
    $page = $driver->getPageSource();
  } catch (\Exception $e) {

    echo $e->getMessage();
    $driver->quit();

    exit ('нет html');
  }

  $html1 = new \simple_html_dom();
  $html1->load($page);

  foreach ($html1->find('a._4zhc5') as $v1) {
    $links[$k][] = 'https://www.instagram.com' . $v1->href;
  }

  $html1->clear();
  unset($html1);

  for ($i = 0; $i < $config['esc']; $i++) {

    try {
      $driver->getKeyboard()->sendKeys(WebDriverKeys::ESCAPE);
    } catch (\Exception $e) {
      continue;
    }

  }

  sleep($sleep);
}

echo 'установлено. config[following]: ' . $config['following'] . N;
echo 'установлено. config[followers]: ' . $config['followers'] . N;

$following = $links['following'];
$followers = $links['followers'];

echo 'фактически. following: ' . count($following) . N;
echo 'фактически. followers: ' . count($followers) . N;

if (count($following) > $config['following'] && count($followers) > $config['followers']) {
  echo 'списки забрались полные' . N;
} else {
  echo 'списки забрались не полные' . N;
  $driver->quit();

  exit;
}

$for_unsuncribe = [];

foreach ($following as $k => $v) {
  if (!in_array($v, $followers)) {
    $for_unsuncribe[] = $v;
  }
}

echo 'total ' . count($for_unsuncribe);
echo 'all list <pre>';

foreach ($for_unsuncribe as $v123) {
  echo $v123 . ' <br>';
}

echo '</pre>';

shuffle($for_unsuncribe);

$for_unsuncribe = array_slice($for_unsuncribe, 0, $config['items']);

echo 'сколько надо отписать: ' . count($for_unsuncribe) . N . N;

foreach ($for_unsuncribe as $v3) {

  try {
    $driver->get($v3);
    echo "<a target='_blank' href='" . $v3 . "'>" . $v3 . "</a>";
  } catch (\Exception $e) {

    echo $e->getMessage();
    echo 'не открылся урл';

    continue;
  }

  sleep($sleep);

  for ($i = 0; $i < 3; $i++) {

    try {
      $page = $driver->getPageSource();
    } catch (\Exception $e) {

      echo $e->getMessage();
      echo 'нет html';

      continue;
    }

    $html2 = new \simple_html_dom();
    $html2->load($page);
    
    $button = $html2->find('button._ah57t', 0)->plaintext; //кнопка отписки
    
    $html2->clear();
    unset($html2);

    if ($button == 'Подписки') {

      try {
        $driver->findElement(WebDriverBy::cssSelector('button._ah57t'))->click();
        sleep($sleep);
      } catch (\Exception $e) {

        echo $e->getMessage();
        echo 'не сработал клик по кнопке "Подписки"';

        continue;
      }
    }

    sleep($sleep);

    if ($button == 'Подписаться') {

      echo ' : кнопка "Подписаться" появилась';
      echo ' : отписка';
      $db->instagram_insert($v3);

      break;
    }
  }

  echo N;

}

$driver->quit();