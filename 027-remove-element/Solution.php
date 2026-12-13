<?php

class Solution
{
    /**
     * @param Integer[] $nums
     * @param Integer $val
     * @return Integer
     */
    function removeElement(array &$nums, int $val): int
    {
        $length = count($nums) - 1;
        $p2 = 0;
        for ($p1 = 0; $p1 <= $length; $p1++) {
            if ($nums[$p1] !== $val) {
                $nums[$p2++] = $nums[$p1];
            }
        }
        return $p2;
    }
}


// ---------------------------------------------------------------
// Test harness
// ---------------------------------------------------------------

/**
 * Runs one LeetCode-style test case.
 *
 * LeetCode judges by: (1) the returned $k, then (2) that the
 * first $k elements of $nums are the expected values, in ANY order.
 * So we sort the first $k of both arrays before comparing.
 */
function runTest(array $nums, int $val, array $expected): void
{
    $k = (new Solution())->removeElement($nums, $val);

    $pass = $k === count($expected);

    if ($pass) {
        $actual = array_slice($nums, 0, $k);
        sort($actual);
        sort($expected);
        $pass = $actual === $expected;
    }

    echo $pass ? "✅ PASS" : "❌ FAIL";
    echo "  val=$val";
    echo "  expected k=" . count($expected);
    echo "  got k=$k\n";

    if (!$pass) {
        echo "   nums after call: [" . implode(', ', $nums) . "]\n";
    }
}

// --- Official examples -----------------------------------------

// Example 1: nums = [3,2,2,3], val = 3 → k = 2, first two are [2,2]
runTest([3, 2, 2, 3], 3, [2, 2]);

// Example 2: nums = [0,1,2,2,3,0,4,2], val = 2 → k = 5,
// first five are {0,1,3,0,4} in any order
runTest([0, 1, 2, 2, 3, 0, 4, 2], 2, [0, 1, 3, 0, 4]);

// --- Edge cases ------------------------------------------------

// Empty array → k = 0
runTest([], 1, []);

// No occurrences of val → k = original length
runTest([1, 2, 3, 4], 5, [1, 2, 3, 4]);

// All elements equal val → k = 0
runTest([2, 2, 2, 2], 2, []);

// Single element, removed
runTest([1], 1, []);

// Single element, kept
runTest([1], 2, [1]);

// val at the beginning
runTest([3, 1, 2, 4], 3, [1, 2, 4]);

// val at the end
runTest([1, 2, 4, 3], 3, [1, 2, 4]);

// Interleaved removals
runTest([0, 2, 0, 2, 0], 2, [0, 0, 0]);

// Duplicates that must survive
runTest([1, 1, 2, 1, 1], 2, [1, 1, 1, 1]);