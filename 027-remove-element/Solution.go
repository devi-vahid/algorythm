//go:build ignore

package main

import (
	"fmt"
	"sort"
)

func removeElement(nums []int, val int) int {
	length := len(nums)
	j := 0
	for i := 0; i < length; i++ {
	    if nums[i] != val {
	        nums[j] = nums[i]
	        j++
	    }
	}
	return j
}

// ---------------------------------------------------------------
// Test harness
// ---------------------------------------------------------------

// runTest runs one LeetCode-style test case.
//
// LeetCode judges by: (1) the returned k, then (2) that the
// first k elements of nums are the expected values, in ANY order.
// So we sort the first k of both slices before comparing.
func runTest(nums []int, val int, expected []int) {
	// Deep-copy the input so the caller's slice isn't mutated between tests.
	input := make([]int, len(nums))
	copy(input, nums)

	k := removeElement(input, val)

	pass := k == len(expected)

	if pass {
		actual := make([]int, k)
		copy(actual, input[:k])
		want := make([]int, len(expected))
		copy(want, expected)
		sort.Ints(actual)
		sort.Ints(want)
		pass = slicesEqual(actual, want)
	}

	if pass {
		fmt.Printf("✅ PASS")
	} else {
		fmt.Printf("❌ FAIL")
	}
	fmt.Printf("  val=%d  expected k=%d  got k=%d\n", val, len(expected), k)

	if !pass {
		fmt.Printf("   nums after call: %v\n", input)
	}
}

func slicesEqual(a, b []int) bool {
	if len(a) != len(b) {
		return false
	}
	for i := range a {
		if a[i] != b[i] {
			return false
		}
	}
	return true
}

func main() {
	// --- Official examples -----------------------------------------

	// Example 1: nums = [3,2,2,3], val = 3 → k = 2, first two are [2,2]
	runTest([]int{3, 2, 2, 3}, 3, []int{2, 2})

	// Example 2: nums = [0,1,2,2,3,0,4,2], val = 2 → k = 5,
	// first five are {0,1,3,0,4} in any order
	runTest([]int{0, 1, 2, 2, 3, 0, 4, 2}, 2, []int{0, 1, 3, 0, 4})

	// --- Edge cases ------------------------------------------------

	// Empty slice → k = 0
	runTest([]int{}, 1, []int{})

	// No occurrences of val → k = original length
	runTest([]int{1, 2, 3, 4}, 5, []int{1, 2, 3, 4})

	// All elements equal val → k = 0
	runTest([]int{2, 2, 2, 2}, 2, []int{})

	// Single element, removed
	runTest([]int{1}, 1, []int{})

	// Single element, kept
	runTest([]int{1}, 2, []int{1})

	// val at the beginning
	runTest([]int{3, 1, 2, 4}, 3, []int{1, 2, 4})

	// val at the end
	runTest([]int{1, 2, 4, 3}, 3, []int{1, 2, 4})

	// Interleaved removals
	runTest([]int{0, 2, 0, 2, 0}, 2, []int{0, 0, 0})

	// Duplicates that must survive
	runTest([]int{1, 1, 2, 1, 1}, 2, []int{1, 1, 1, 1})

	// nil slice — a valid edge case in Go, not in PHP
	runTest(nil, 1, nil)
}