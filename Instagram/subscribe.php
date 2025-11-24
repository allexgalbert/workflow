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
  'url' => 'https://www.instagram.com/N/', //донор фоловеров
  'items' => 700, //нужное кол-во
];

$driver = RemoteWebDriver::create('http://localhost:4444/wd/hub', DesiredCapabilities::chrome(), 5000);

$sleep = 3;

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

try {
  $driver->get($config['url']);
} catch (\Exception $e) {

  echo $e->getMessage();
  $driver->quit();

  exit ('не открылся урл');
}

sleep($sleep);

try {
  $driver->findElement(WebDriverBy::cssSelector('a._s53mj'))->click();
} catch (\Exception $e) {

  echo $e->getMessage();
  $driver->quit();

  exit ('не сработал клик по кнопке "Показать фоловеров"');
}

sleep($sleep);

try {
  $driver->findElement(WebDriverBy::cssSelector('div._4gt3b'))->click();
} catch (\Exception $e) {

  echo $e->getMessage();
  $driver->quit();

  exit ('не сработал клик по списку фоловеров');
}

sleep($sleep);

for ($i = 0; $i < 5000; $i++) {
  try {
    $driver->getKeyboard()->sendKeys(WebDriverKeys::PAGE_DOWN);
  } catch (\Exception $e) {
    continue;
  }

  if (in_array($i, range(0, 3000, 300))) {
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

$links = [];

foreach ($html1->find('a._4zhc5') as $v1) {
  $link = 'https://www.instagram.com' . $v1->href;

  if ($db->instagram_check($link)) {
    echo "<a target='_blank' href='" . $link . "'>" . $link . "</a>" . ' есть в базе' . N;
  } else {
    echo "<a target='_blank' href='" . $link . "'>" . $link . "</a>" . ' нет в базе' . N;
    $links[] = $link;
  }

}

$html1->clear();

unset($html1);

shuffle($links);

$links = array_slice($links, 0, $config['items']);

echo 'Всего: ' . count($links) . N . N;

foreach ($links as $v2) {

  try {
    $driver->get($v2);
    echo "<a target='_blank' href='" . $v2 . "'>" . $v2 . "</a>";
  } catch (\Exception $e) {

    echo $e->getMessage();
    echo 'не открылся урл';

    continue;
  }

  sleep($sleep);

  try {
    $page = $driver->getPageSource();
  } catch (\Exception $e) {

    echo $e->getMessage();
    echo 'нет html';

    continue;
  }

  $html2 = new \simple_html_dom();
  $html2->load($page);

  $button = $html2->find('button._ah57t', 0)->plaintext;

  if ($button == 'Подписаться') {

    try {
      $driver->findElement(WebDriverBy::cssSelector('button._ah57t'))->click();
      echo ' : подписка';
    } catch (\Exception $e) {

      echo $e->getMessage();
      echo 'не сработал клик по кнопке "Подписаться"';

      continue;
    }

    sleep($sleep);
  }

  foreach ($html2->find('a._8mlbc') as $k3 => $v3) {

    if ($k3 > rand(0, 1)) {
      break;
    }

    try {
      $driver->findElement(WebDriverBy::cssSelector('a[href="' . $v3->href . '"]'))->click();
    } catch (\Exception $e) {

      echo $e->getMessage();
      echo 'не сработал клик по фотке';

      continue;
    }

    sleep($sleep);

    try {
      $page = $driver->getPageSource();
    } catch (\Exception $e) {

      echo $e->getMessage();
      echo 'нет html';

      continue;
    }

    $html3 = new \simple_html_dom();
    $html3->load($page);
    $heart = $html3->find('a._ebwb5 span', 0)->plaintext;

    if ($heart == 'Нравится') {

      try {
        $driver->findElement(WebDriverBy::cssSelector('a._ebwb5'))->click();
        echo ' : лайк';
      } catch (\Exception $e) {

        echo $e->getMessage();
        echo 'не сработал клик по сердечку';

        continue;
      }

      sleep($sleep);
    }

    $html3->clear();
    unset($html3);

    try {
      $driver->getKeyboard()->sendKeys(WebDriverKeys::ESCAPE);
    } catch (\Exception $e) {

      echo $e->getMessage();
      echo 'не сработал Esc на фотке';

      continue;
    }

    sleep($sleep);

  }

  echo N;

  $html2->clear();
  unset($html2);
}

$driver->quit();