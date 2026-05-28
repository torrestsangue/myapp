<?php
namespace Config;
use CodeIgniter\Config\BaseConfig;

class Cors extends BaseConfig
{
    public array $default = [
        'allowedOrigins'     => ['*'],
        'allowedHeaders'     => ['Content-Type', 'Authorization'],
        'allowedMethods'     => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
        'exposedHeaders'     => [],
        'maxAge'             => 7200,
        'supportsCredentials'=> false,
    ];
}