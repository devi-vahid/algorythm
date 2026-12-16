<?php

class Solution
{
    /**
     * @param Integer[] $nums
     * @return Integer
     */
    function removeDuplicates(array &$nums): int
    {
        # [1, 1, 1, 2, 2, 3]
        if (empty($nums)) {
            return 0;
        }
        $arrayLength = count($nums);
        if ($arrayLength <= 1) {
            return 1;
        }
        $p2 = 2;
        for ($p1 = 2; $p1 < $arrayLength; $p1++) {
            if ($nums[$p1] !== $nums[$p2 - 2]) {
                $nums[$p2++] = $nums[$p1];
            }
        }
        return $p2;
    }
}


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

runTest([1, 1, 1, 2, 2, 3], [1, 1, 2, 2, 3]);
runTest([0, 0, 1, 1, 1, 2, 2, 3, 3, 4], [0, 0, 1, 1, 2, 2, 3, 3, 4]);
runTest([], []);
runTest([1], [1]);
runTest([1, 1], [1, 1]);
runTest([1, 1, 1], [1, 1]);
runTest([1, 1, 1, 1], [1, 1]);
runTest([1, 2, 3], [1, 2, 3]);
runTest([1, 1, 2, 2, 3, 3], [1, 1, 2, 2, 3, 3]);
runTest([1, 1, 1, 2, 2, 2, 3, 3, 3], [1, 1, 2, 2, 3, 3]);
runTest([-3, -3, -3, -1, 0, 0, 0, 2], [-3, -3, -1, 0, 0, 2]);
runTest([1, 2, 2, 2], [1, 2, 2]);
runTest([1, 1, 1, 2], [1, 1, 2]);