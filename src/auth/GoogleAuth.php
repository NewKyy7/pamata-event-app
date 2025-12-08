<?php
use Google\Client;

class GoogleAuth {

    public static function getClient(){
        $client = new Client();
        $client->setClientId($_ENV['GOOGLE_CLIENT_ID']);
        $client->setClientSecret($_ENV['GOOGLE_CLIENT_SECRET']);
        $client->setRedirectUri($_ENV['GOOGLE_REDIRECT']);

        $client->addScope("email");
        $client->addScope("profile");

        return $client;
    }
}
