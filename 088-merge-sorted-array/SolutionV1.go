//go:build ignore

package main

import "fmt"


func merge(nums1 []int, m int, nums2 []int, n int) {
    pointer1 := m - 1
    pointer2 := n - 1
    length := (m + n) - 1
    for pointer2 >= 0 {
        if pointer1 >= 0 && nums1[pointer1] > nums2[pointer2] {
            nums1[length] = nums1[pointer1]
            pointer1--
        } else {
            nums1[length] = nums2[pointer2]
            pointer2--
        }
        length--
    }
}

func main() {

	nums1 := []int{1, 2, 3, 0, 0, 0}
	merge(nums1, 3, []int{2, 5, 6}, 3)
	fmt.Println(nums1)

	nums1 = []int{1}
	merge(nums1, 1, []int{}, 0)
	fmt.Println(nums1)

	nums1 = []int{0}
	merge(nums1, 0, []int{1}, 1)
	fmt.Println(nums1)
}