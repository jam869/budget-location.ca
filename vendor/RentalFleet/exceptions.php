<?php

class ApiConnectTimeoutException extends Exception {
    // public function __construct()
    // {
    //     parent::__construct("La connection à l'API a expiré. Veuillez vérifier votre connexion internet et réessayer.");
    // }
}
class ApiResponseTimeoutException extends Exception {
    // public function __construct()
    // {
    //     parent::__construct("Le serveur de l'API a mis trop de temps à répondre. Veuillez réessayer plus tard.");
    // }
}
class ApiUnavailableException extends Exception {
    // public function __construct()
    // {
    //     parent::__construct("L'API est actuellement indisponible. Veuillez réessayer plus tard.");
    // }
}
?>