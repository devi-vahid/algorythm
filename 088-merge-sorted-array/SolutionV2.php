<?php

class SolutionV2
{
    function merge(array &$nums1, int $m, array $nums2, int $n): void
    {
        if ($n == 0) {
            return;
        }
        if ($m == 0) {
            $nums1 = $nums2;
            return;
        }
        $pointer1 = $m - 1;
        $pointer2 = $n - 1;
        $length = ($m + $n) - 1;
        while ($pointer2 >= 0) {
            if ($pointer1 >= 0 && $nums1[$pointer1] > $nums2[$pointer2]) {
                $nums1[$length--] = $nums1[$pointer1--];
            } else {
                $nums1[$length--] = $nums2[$pointer2--];
            }
        }
    }
}

$nums1 = [1, 2, 3, 0, 0, 0];
(new SolutionV2())->merge($nums1, 3, [2, 5, 6], 3);
print_r($nums1);
$nums1 = [1];
(new SolutionV2())->merge($nums1, 1, [], 0);
print_r($nums1);
$nums1 = [0];
(new SolutionV2())->merge($nums1, 0, [1], 1);
print_r($nums1);