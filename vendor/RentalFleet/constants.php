<?php

// Méthodes HTTP
const HTTP_METHOD_GET = 'GET';

// Statut HTTP
const HTTP_STATUS_OK = 200;

// En-têtes HTTP
const HTTP_HEADER_ACCEPT = 'accept';
const HTTP_HEADER_CONTENT_TYPE = 'content-type';
const API_CDN = 'https://cdn.rental-fleet.com/';

// Types de contenu
const CONTENT_TYPE_APPLICATION_JSON = 'application/json';
const CONTENT_TYPE_TEXT_PLAIN = 'text/plain';

// Routes de base
// Dans ce projet on va garder les routes au plus simple possible
const ROUTE_PRODUCTS = '/products';

// API domain
const API_DOMAIN = 'http://api.rental-fleet.com:8080';

$ini_array = parse_ini_file(__DIR__ . '//../../api.ini', true);
define('RENTALFLEET_API_KEY', $ini_array['api']['key']);