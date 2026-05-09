<?php
/**
 * Summary of calculate_execution_time
 * @param int $start_time
 * @param int $end_time
 * @param string $result_unit The unit in which to return the execution time. Default is 's' for seconds. Other options are 'm' for minutes, 'ms' for milliseconds, and 'us' for microseconds.
 * @return string
 */
function calculate_execution_time(int $start_time, int $end_time, string $result_unit = 'ms'): string
{
    $result_unit = strtolower($result_unit);
    if (!in_array($result_unit, ['s', 'm', 'ms', 'us'])) {
        throw new InvalidArgumentException("Invalid result unit: {$result_unit}. Use 's', 'm', 'ms', or 'us'.");
    }
    match ($result_unit) {
        'm' => $execution_time = ceil(($end_time - $start_time) / 60) . ' minutes',
        's' => $execution_time = ceil($end_time - $start_time) . ' seconds',
        'ms' => $execution_time = ceil(($end_time - $start_time) * 1000) . ' milliseconds',
        'us' => $execution_time = ceil(($end_time - $start_time) * 1000000) . ' microseconds',
        default => throw new InvalidArgumentException("Invalid result unit: $result_unit. Use 's', 'm', 'ms', or 'us'."),
    };

    return (string) $execution_time;
}

function log_data(string $file_name, string $message, array $data = []): void
{
    $filePath = __DIR__ . "/logs/{$file_name}.log";
    $time = date('Y-m-d H:i:s');

    $logEntry = "[INFO] [{$time}] - {$message}\n";
    if (!empty($data)) {
        $logEntry .= json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n\n";
    }

    file_put_contents($filePath, $logEntry, FILE_APPEND);
}

function log_data_daily(string $file_name, string $message, array $data = []): void
{
    $file_name .= "_" . date('Y-m-d');
    log_data($file_name, $message, $data);
}

function monitor_execution_time_for_function(callable $function, array $args = [], string $result_unit = 'ms'): array
{
    $start_time = time();

    if (is_string($function)) {
        $result = call_user_func_array($function, $args);
    } else if (is_callable($function)) {
        $result = $function(...$args);
    } else {
        throw new InvalidArgumentException("Invalid function provided. Must be a callable or a string representing a function name.");
    }

    $end_time = time();

    return [
        'execution_time' => calculate_execution_time($start_time, $end_time, $result_unit),
        'result' => $result
    ];
}

function echo_execution_time_for_function(callable $function, array $args = [], string $result_unit = 'ms'): void
{
    $stringified_args = substr(json_encode($args), 0, 100) . (strlen(json_encode($args)) > 100 ? '...' : '');
    $exec = monitor_execution_time_for_function($function, $args, $result_unit);
    echo "--\nThe execution time with input {$stringified_args} is: {$exec['execution_time']}\nResult: {$exec['result']}\n--\n";
}