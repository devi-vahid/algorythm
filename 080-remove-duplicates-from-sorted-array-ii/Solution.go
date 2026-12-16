//go:build ignore

package main

import "fmt"

func removeDuplicates(nums []int) int {
	if nums == nil {
	   return 0
	}
    arrayLength := len(nums)
    if arrayLength <= 2  {
        return arrayLength
    }
    p2 := 2
    for p1 := 2; p1 < arrayLength; p1++ {
        if nums[p1] != nums[p2 - 2] {
            nums[p2] = nums[p1]
            p2++
        }
    }
    return p2
}

func runTest(nums []int, expected []int) {
	input := make([]int, len(nums))
	copy(input, nums)

	k := removeDuplicates(input)

	pass := k == len(expected)

	if pass {
		actual := make([]int, k)
		copy(actual, input[:k])
		pass = slicesEqual(actual, expected)
	}

	if pass {
		fmt.Printf("✅ PASS")
	} else {
		fmt.Printf("❌ FAIL")
	}
	fmt.Printf("  expected k=%d  got k=%d\n", len(expected), k)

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
	runTest([]int{1, 1, 1, 2, 2, 3}, []int{1, 1, 2, 2, 3})
	runTest([]int{0, 0, 1, 1, 1, 2, 2, 3, 3, 4}, []int{0, 0, 1, 1, 2, 2, 3, 3, 4})
	runTest([]int{}, []int{})
	runTest([]int{1}, []int{1})
	runTest([]int{1, 1}, []int{1, 1})
	runTest([]int{1, 1, 1}, []int{1, 1})
	runTest([]int{1, 1, 1, 1}, []int{1, 1})
	runTest([]int{1, 2, 3}, []int{1, 2, 3})
	runTest([]int{1, 1, 2, 2, 3, 3}, []int{1, 1, 2, 2, 3, 3})
	runTest([]int{1, 1, 1, 2, 2, 2, 3, 3, 3}, []int{1, 1, 2, 2, 3, 3})
	runTest([]int{-3, -3, -3, -1, 0, 0, 0, 2}, []int{-3, -3, -1, 0, 0, 2})
	runTest([]int{1, 2, 2, 2}, []int{1, 2, 2})
	runTest([]int{1, 1, 1, 2}, []int{1, 1, 2})
	runTest(nil, nil)
}