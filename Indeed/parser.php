<?php

error_reporting(E_ALL ^ E_DEPRECATED);
set_time_limit(0);
setlocale(LC_ALL, 'en_US.utf-8');

require 'сurl.php';
require 'simple_html_dom.php';
require 'db.php';

$db = new Db();

$subcategories = $db->select_subcategories();

foreach ($subcategories as $subcategory) {

  for ($i = 0; $i <= 10 * 100; $i = $i + 10) {

    $url = 'https://www.indeed.co.uk/jobs?q=' .
      urlencode($subcategory['name']) .
      '&start=' .
      $i;

    $page = Curl::getpage($url);
    $html = new simple_html_dom();
    $html->load($page['content']);

    foreach ($html->find('td#resultsCol div.result') as $v) {

      $user = trim($v->find('span.company', 0)->plaintext);
      $city = trim($v->find('span.location', 0)->plaintext);
      $salary = get_salary(trim($v->find('td.snip span.no-wrap', 0)->plaintext));

      $city_exists = $db->select_city($city);

      if ($city_exists) {
        $countries_id = $city_exists['countries_id'];
        $cities_id = $city_exists['id'];
      } else {
        $countries_id = NULL;
        $cities_id = NULL;
      }

      $user_exists = $db->select_user($user);

      if ($user_exists) {
        $users_id = $user_exists['id'];
      } else {
        $users_id = $db->insert_user($user);
      }

      if ($salary['salary_currency'] == '£') {
        $currencies_id = 2;
      } else if ($salary['salary_currency'] == '$') {
        $currencies_id = 1;
      } else {
        $currencies_id = 1;
      }

      $project = [
        'users_id' => $users_id,
        'countries_id' => $countries_id,
        'cities_id' => $cities_id,
        'currencies_id' => $currencies_id,
        'name' => trim($v->find('h2 a.turnstileLink', 0)->plaintext),
        'description' => trim($v->find('td.snip span.summary', 0)->plaintext),
        'salary_by_fix' => $salary['salary_by_fix'],
        'salary_by_hour' => intval(($salary['salary_by_hour'] / 8) * 160),
        'visible' => '1',
        'type' => '2',
        'url' => 'https://www.indeed.co.uk' . trim($v->find('h2 a.turnstileLink', 0)->href),
      ];

      $projects_id = $db->insert_project($project);

      $db->insert_projects_has_subcategories($projects_id, $subcategory['id']);

    }
    unset($html);
  }
}

function get_salary($v) {

  $salary = [
    'salary_by_fix' => 0, // за год
    'salary_by_hour' => 0, // за месяц
    'salary_currency' => '', // валюта
  ];

  $regexp_currency = '(?<regexp_currency>\\$|£)';
  $regexp_salary = '(?<regexp_salary>.+?)';

  if (preg_match("~a year~isu", $v) == 1) {

    //£28,000 - £30,000 a year
    if (preg_match("~\-~isu", $v) == 1) {

      if (preg_match("~^" . $regexp_currency . $regexp_salary . "\s~isu", $v, $match) == 1) {
        $salary['salary_by_fix'] = str_replace(',', '', $match['regexp_salary']);
        $salary['salary_currency'] = $match['regexp_currency'];
      }

    } else {
      
      //£25,000 a year
      if (preg_match("~^" . $regexp_currency . $regexp_salary . "\s~isu", $v, $match) == 1) {
        $salary['salary_by_fix'] = str_replace(',', '', $match['regexp_salary']);
        $salary['salary_currency'] = $match['regexp_currency'];
      }

    }

  }

  if (preg_match("~a day~isu", $v) == 1) {

    //£120 - £150 a day
    if (preg_match("~\-~isu", $v) == 1) {

      if (preg_match("~^" . $regexp_currency . $regexp_salary . "\s~isu", $v, $match) == 1) {
        $salary['salary_by_hour'] = str_replace(',', '', $match['regexp_salary']);
        $salary['salary_currency'] = $match['regexp_currency'];
      }

    } else {

      //£500 a day
      if (preg_match("~^" . $regexp_currency . $regexp_salary . "\s~isu", $v, $match) == 1) {
        $salary['salary_by_hour'] = str_replace(',', '', $match['regexp_salary']);
        $salary['salary_currency'] = $match['regexp_currency'];
      }
      
    }

  }

  return $salary;
}