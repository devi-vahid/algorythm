<?php

class Solution
{
    /**
     * @param Integer[] $nums
     * @return Integer
     */
    function removeDuplicates(array &$nums): int
    {
        if (empty($nums)) {
            return 0;
        }
        $p2 = 1;
        for ($p1 = 1; $p1 < count($nums); $p1++) {
            if ($nums[$p2 - 1] !== $nums[$p1]) {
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
 * LC 26 judges by: (1) the returned $k, then (2) that the first
 * $k elements of $nums are the expected unique values, IN ORDER.
 * Unlike LC 27, we do NOT sort before comparing — because $nums is
 * sorted input, the unique values appear in sorted order, and the
 * judge checks that exact sequence.
 */
function runTest(array $nums, array $expected): void
{
    $k = (new Solution())->removeDuplicates($nums);

    $pass = $k === count($expected);

    if ($pass) {
        $actual = array_slice($nums, 0, $k);
        $pass = $actual === $expected;
    }

    echo $pass ? "✅ PASS" : "❌ FAIL";
    echo "  expected k=" . count($expected);
    echo "  got k=$k\n";

    if (!$pass) {
        echo "   nums after call: [" . implode(', ', $nums) . "]\n";
    }
}

// --- Official examples -----------------------------------------

// Example 1: [1,1,2] → k=2, first two are [1,2]
runTest([1, 1, 2], [1, 2]);

// Example 2: [0,0,1,1,1,2,2,3,3,4] → k=5, first five are [0,1,2,3,4]
runTest([0, 0, 1, 1, 1, 2, 2, 3, 3, 4], [0, 1, 2, 3, 4]);

// --- Edge cases ------------------------------------------------

// Empty array → k = 0
runTest([], []);

// Single element → k = 1
runTest([1], [1]);

// All duplicates → k = 1
runTest([1, 1, 1, 1], [1]);

// No duplicates → k = length, array untouched
runTest([1, 2, 3, 4, 5], [1, 2, 3, 4, 5]);

// Two identical → k = 1
runTest([1, 1], [1]);

// Two different → k = 2
runTest([1, 2], [1, 2]);

// Negatives and zero, interleaved runs
runTest([-3, -3, -1, 0, 0, 0, 2], [-3, -1, 0, 2]);

// Duplicates at the end
runTest([1, 2, 3, 3, 3], [1, 2, 3]);

// Duplicates at the start
runTest([1, 1, 1, 2, 3], [1, 2, 3]);

// Larger mixed input
runTest([-5, -5, -4, -3, -3, -2, 0, 0, 1, 1, 2], [-5, -4, -3, -2, 0, 1, 2]);