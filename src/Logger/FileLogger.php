<?php

namespace M365Sync\Logger;

class FileLogger implements LoggerInterface
{
    private string $logFile;
    private string $logLevel;

    private const LEVELS = [
        'DEBUG' => 0,
        'INFO' => 1,
        'WARNING' => 2,
        'ERROR' => 3
    ];

    public function __construct(string $logFile, string $logLevel = 'INFO')
    {
        $this->logFile = $logFile;
        $this->logLevel = strtoupper($logLevel);
        $this->ensureLogDirectory();
    }

    public function info(string $message, array $context = []): void
    {
        $this->log('INFO', $message, $context);
    }

    public function warning(string $message, array $context = []): void
    {
        $this->log('WARNING', $message, $context);
    }

    public function error(string $message, array $context = []): void
    {
        $this->log('ERROR', $message, $context);
    }

    public function debug(string $message, array $context = []): void
    {
        $this->log('DEBUG', $message, $context);
    }

    private function log(string $level, string $message, array $context = []): void
    {
        if ($this->shouldLog($level)) {
            $timestamp = date('Y-m-d H:i:s');
            $contextStr = !empty($context) ? ' ' . json_encode($context) : '';
            $logMessage = "[{$timestamp}] [{$level}] {$message}{$contextStr}" . PHP_EOL;
            file_put_contents($this->logFile, $logMessage, FILE_APPEND | LOCK_EX);
        }
    }

    private function shouldLog(string $level): bool
    {
        if (!isset(self::LEVELS[$level]) || !isset(self::LEVELS[$this->logLevel])) {
            return true;
        }
        return self::LEVELS[$level] >= self::LEVELS[$this->logLevel];
    }

    private function ensureLogDirectory(): void
    {
        $directory = dirname($this->logFile);
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }
    }
}

