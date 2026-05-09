<?php

require_once __DIR__ . '/../../functions.php';

/**
 * Search for an index for an element in an array using linear/simple/sequential search.
 * It's basically like a brute force where we search each individual element sequentially till we find the index of the element we're looking for.
 *
 * @param array $arr
 * @param int $target
 * @return int
 */
function simple_search(array $arr, int $target): int
{
    for ($i = 0; $i <= (count($arr) - 1); $i++) {
        if ($arr[$i] === $target) {
            return $i;
        }
    }
    return -1;
}

echo_execution_time_for_function(fn() => simple_search(range(1, 5_000), 1_000));
echo_execution_time_for_function(fn() => simple_search(range(1, 10_000), 10_000));
echo_execution_time_for_function(fn() => simple_search(range(1, 100_000), 99_999));
echo_execution_time_for_function(fn() => simple_search(range(1, 1_000_000), 999_999));