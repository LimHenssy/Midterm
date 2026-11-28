<?php

namespace Config;

use CodeIgniter\Database\Config;

class Database extends Config
{
    public string $filesPath = APPPATH . 'Database' . DIRECTORY_SEPARATOR;
    public string $defaultGroup = 'default';

    public array $default = [
        'DSN'          => '',
        'hostname'     => '',
        'username'     => '',
        'password'     => '',
        'database'     => '',
        'DBDriver'     => 'MySQLi',
        'DBPrefix'     => '',
        'pConnect'     => false,
        'DBDebug'      => true,
        'charset'      => 'utf8mb4',
        'DBCollat'     => 'utf8mb4_general_ci',
        'swapPre'      => '',
        'encrypt'      => [
            'ssl_verify' => false, // Prevents self-signed cert verification failure on Render containers
        ],
        'compress'     => false,
        'strictOn'     => false,
        'failover'     => [],
        'port'         => 3306,
        'numberNative' => false,
    ];

    public array $tests = [
        'DSN'         => '',
        'hostname'    => '127.0.0.1',
        'username'    => '',
        'password'    => '',
        'database'    => ':memory:',
        'DBDriver'    => 'SQLite3',
        'DBPrefix'    => 'db_',
        'pConnect'    => false,
        'DBDebug'     => true,
        'charset'     => 'utf8',
        'DBCollat'    => '',
        'swapPre'     => '',
        'encrypt'     => false,
        'compress'    => false,
        'strictOn'    => false,
        'failover'    => [],
        'port'        => 3306,
        'foreignKeys' => true,
        'busyTimeout' => 1000,
    ];

    public function __construct()
    {
        parent::__construct();

        $getEnvVar = static function (string $key, $default = '') {
            $val = getenv($key);
            if ($val !== false && $val !== '') {
                return $val;
            }
            if (!empty($_ENV[$key])) {
                return $_ENV[$key];
            }
            if (!empty($_SERVER[$key])) {
                return $_SERVER[$key];
            }
            return $default;
        };

        $this->default['hostname'] = $getEnvVar('DB_HOST', $getEnvVar('database.default.hostname', $this->default['hostname']));
        $this->default['username'] = $getEnvVar('DB_USER', $getEnvVar('database.default.username', $this->default['username']));
        $this->default['password'] = $getEnvVar('DB_PASS', $getEnvVar('database.default.password', $this->default['password']));
        $this->default['database'] = $getEnvVar('DB_NAME', $getEnvVar('database.default.database', $this->default['database']));
        $this->default['port']     = (int) $getEnvVar('DB_PORT', $getEnvVar('database.default.port', $this->default['port'] ?: 3306));

        if (ENVIRONMENT === 'testing') {
            $this->defaultGroup = 'tests';
        }
    }
}
