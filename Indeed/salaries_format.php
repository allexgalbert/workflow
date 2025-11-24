<?php

$salaries = [
  '£28,000 - £30,000 a year',
  '£25,000 a year',
  '£120 - £150 a day',
  '£500 a day',
];

foreach ($salaries as $v) {

  $salary = 0;

  if (preg_match("~year~isu", $v) == 1) {

    //£28,000 - £30,000 a year
    if (preg_match("~\-~isu", $v) == 1) {
      
      if (preg_match("~^£(.+?)\s~isu", $v, $match) == 1) {
        $salary = str_replace(',', '', $match[1]);
      }

    } else {

      //£25,000 a year
      if (preg_match("~^£(.+?)\s~isu", $v, $match) == 1) {
        $salary = str_replace(',', '', $match[1]);
      }

    }
  }

  if (preg_match("~day~isu", $v) == 1) {

    //£120 - £150 a day
    if (preg_match("~\-~isu", $v) == 1) {

      if (preg_match("~^£(.+?)\s~isu", $v, $match) == 1) {
        $salary = str_replace(',', '', $match[1]);
        $salary = intval($salary / 8); // делим зарплату в день на 8 часов
      }

    } else {

      //£500 a day
      if (preg_match("~^£(.+?)\s~isu", $v, $match) == 1) {
        $salary = str_replace(',', '', $match[1]);
        $salary = intval($salary / 8); // делим зарплату в день на 8 часов
      }
      
    }

  }

}