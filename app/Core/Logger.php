<?php

namespace App\Core;

class Logger
{
    private static $instance = null;
    private $logFile;

    private function __construct()
    {
        $logDir = \LOG_PATH; 
        
        if (!file_exists($logDir)) {
            mkdir($logDir, 0777, true);
        }

        $this->logFile = $logDir . '/app.log';
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function log($level, $message)
    {
        $date = date('Y-m-d H:i:s');
        $formattedMessage = "[$date] [$level] $message" . PHP_EOL;
        file_put_contents($this->logFile, $formattedMessage, FILE_APPEND);
    }

    public function info($message)
    {
        $this->log('INFO', $message);
    }

    public function error($message)
    {
        $this->log('ERROR', $message);
    }

    public function warning($message)
    {
        $this->log('WARNING', $message);
    }
}