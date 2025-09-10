<!-- bai8
<?php
function giaiPTB2($a, $b, $c) {
    if ($a == 0) {
        if ($b == 0) {
            return $c == 0 ? "Vô số nghiệm" : "Vô nghiệm";
        }
        return "Nghiệm: x = " . (-$c / $b);
    }
    $delta = $b*$b - 4*$a*$c;
    if ($delta < 0) return "Vô nghiệm";
    if ($delta == 0) return "Nghiệm kép: x = " . (-$b / (2*$a));
    $x1 = (-$b + sqrt($delta)) / (2*$a);
    $x2 = (-$b - sqrt($delta)) / (2*$a);
    return "x1 = $x1, x2 = $x2";
}
echo giaiPTB2(1, -3, 2);
?>
//bai9
<?php
function veHCN($rows, $cols) {
    for ($i = 1; $i <= $rows; $i++) {
        for ($j = 1; $j <= $cols; $j++) {
            if ($i == 1 || $i == $rows || $j == 1 || $j == $cols) {
                echo "* ";
            } else {
                echo "  ";
            }
        }
        echo "\n";
    }
}

veHCN(5, 7);
?>
//bai10
<?php
function tinhTBC($arr) {
    if (count($arr) == 0) return 0;
    $sum = array_sum($arr);
    return $sum / count($arr);
}

echo tinhTBC([2, 4, 6, 8, 10]); // Kết quả: 6
?>