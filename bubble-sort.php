<?php 

$numbers = [64, -23, 34, 25, 12, -45, 22, 11, 90, -12, 34, 88, -23, 76, 50, 0, -5, 22, 11];

function bubbleSort($numbers){
    for($i = 0; $i < count($numbers) - 1; $i++){
        for($j = 0; $j < count($numbers) -1 - $i; $j++){
            if($numbers[$j] > $numbers[$j + 1] ){
                $current = $numbers[$j];
                $numbers[$j] = $numbers[$j + 1];
                $numbers[$j + 1] = $current;
            }
        }
    }

    return $numbers;
}

echo "<h2>Bubble Sort Algorithm</h2>";
echo '<h3>Original Array:</h3>';
echo '<pre>';
print_r($numbers);
echo '</pre>';

$sortedNumbers = bubbleSort($numbers);
echo '<h3>Sorted Array:</h3>';
echo '<pre>';
print_r($sortedNumbers);
echo '</pre>';

?>