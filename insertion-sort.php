<?php 

$numbers = [64, -23, 34, 25, 12, -45, 22, 11, 90, -12, 34, 88, -23, 76, 50, 0, -5, 22, 11];

function insertSort($numbers){

    for($i = 1; $i < count($numbers); $i++){
        $temp = $numbers[$i]; 
        $j = $i - 1; 

        while($j >= 0 && $numbers[$j] > $temp){
            $numbers[$j + 1] = $numbers[$j];
            $j--;
        }

        $numbers[$j + 1] = $temp;

    }

    return $numbers;

}
echo "<h2>Insertion Sort Algorithm</h2>";
echo "<h3>Original Array:</h3>";
echo "<pre>";
print_r($numbers);
echo "</pre>";

$sortedNumbers = insertSort($numbers);

echo "<h3>Sorted Array:</h3>";
echo "<pre>";
print_r($sortedNumbers);
echo "</pre>";



?>