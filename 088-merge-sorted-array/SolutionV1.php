<?php

class SolutionV1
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
        $len = $m + $n;
        for ($i = $len - 1; $i >= 0; $i--) {
            echo "$i, $m, $n \n";
            if ($m >= 1 && $n >= 1) {
                if ($nums2[$n - 1] > $nums1[$m - 1]) {
                    $nums1[$i] = $nums2[$n - 1];
                    $n--;
                } else {
                    $nums1[$i] = $nums1[$m - 1];
                    $m--;
                }
            } elseif ($m >= 1) {
                $nums1[$i] = $nums1[$m - 1];
                $m--;
            } elseif ($n >= 1) {
                $nums1[$i] = $nums2[$n - 1];
                $n--;
            }
        }
    }
}

$nums1 = [1, 2, 3, 0, 0, 0];
(new SolutionV1())->merge($nums1, 3, [2, 5, 6], 3);
print_r($nums1);
$nums1 = [1];
(new SolutionV1())->merge($nums1, 1, [], 0);
print_r($nums1);
$nums1 = [0];
(new SolutionV1())->merge($nums1, 0, [1], 1);
print_r($nums1);