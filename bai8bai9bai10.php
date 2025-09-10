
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