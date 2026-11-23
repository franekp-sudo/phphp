<?php
//Zadanie 1
$sale = ["Sala 101", "Sala 102", "Sala 103"];
echo $sale[0];
// Zadanie 2
$nauczyciele = ["Anna Kowalska", "Piotr Nowak"];
$nauczyciele[] = "Maria Wiśniewska";

foreach ($nauczyciele as $nauczyciel) {
    echo $nauczyciel . "<br>";
}
//Zadanie 3
$oceny = [4, 5, 3, 4, 5];
$srednia = array_sum($oceny) / count($oceny);

echo $srednia;
//Zadanie 4
$uczniowie = [ 
    ["imie" => "Maria", "nazwisko" => "Wiśniewska", "ocena" => 4],
    ["imie" => "Anna", "nazwisko" => "Kowalska", "ocena" => 5],
    ["imie" => "Piotr", "nazwisko" => "Nowak", "ocena" => 3]
];
echo'<br />';
print_r($uczniowie[1]["imie"] . " " . $uczniowie[1]["nazwisko"] . " ma ocenę: " . $uczniowie[1]["ocena"]);
?>