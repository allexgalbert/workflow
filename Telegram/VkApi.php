<?php

class VkApi {

  private $token = 'TOKEN';

  private $version = '5.89';

  private $method = 'https://api.vk.com/method/';

  private $confirmation = 'confirmation';

  private $secret = 'SECRET';

  private $message_new = 'message_new';

  private function api($method, $params) {

    $params['access_token'] = $this->token;
    $params['v'] = $this->version;

    $query = http_build_query($params);

    $url = $this->method . $method . '?' . $query;
    
    $curl = curl_init($url);
    
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    
    $json = curl_exec($curl);
    $error = curl_error($curl);

    if ($error) {
      error_log($error);
      throw new Exception("Failed {$method} request");
    }

    curl_close($curl);

    $response = json_decode($json, true);

    if (!$response || !isset($response['response'])) {
      error_log($json);
      throw new Exception("Invalid response for {$method} request");
    }

    return $response['response'];
  }

  public function send_message($peer_id, $message) {

    $this->api('messages.send', [
      'peer_id' => $peer_id,
      'message' => $message,
    ]);

  }

  public function querymanager($type) {
    
    switch ($type) {
      case $this->confirmation:
        echo($this->secret);
        break;

      case $this->message_new:
        return true;
        break;
    }
    
  }

}