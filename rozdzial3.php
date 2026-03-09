<?php
echo"funkcje";
echo"<br>";
function wyswietl_powitanie() // deklaracja funkcji
{
   echo "Witam serdecznie!";
   echo"<br>";  
   echo "Proszę się zarejestrować.";  
}
wyswietl_powitanie();
echo"<br>";
echo"<FUNKCJE REKURENCYJNE>";
echo"<br>";
function silnia($liczba)
{
   if($liczba < 2) 
      return 1;
   else
      return $liczba*silnia($liczba-1);  
}

echo silnia(5);
echo"<br>";
echo"<TABLICE>";
echo"<br>";

$pewna_zmienna = 64; // gdzie X to dowolna wartość

$j = 0; // zmienna pomocnicza
$i = 0; // zmienna iteracyjna

while($i <= $pewna_zmienna) // warunek kontynuacji pętli
{
   if($i % 4 == 0) // jeśli podzielna przez 4
   {
      $tablica[$j] = $i;  // dodaj kolejny element do tablicy
      $j++; // zwiększ indeks o 1
   }
   $i++; // zwiększamy $i o 1, aż przekroczymy $pewna_zmienna
}

for ($i = 0; $i < $j; $i++) // wyświetlenie wszystkich
   echo $tablica[$i]."<br/>"; // elementów tablic
echo"<br>";
echo"<TABLICE wielowymiarowe>";
echo"<br>";
$tablica_ucznia[0] = "Janek";
$tablica_ucznia[1] = "Kowalski";
$tablica_ucznia[2] = "14-10-1995";

$tablica_klasy[0] = $tablica_ucznia;

$tablica_ucznia[0] = "Krzysiek";
$tablica_ucznia[1] = "Nowak";
$tablica_ucznia[2] = "24-12-1994";

$tablica_klasy[1] = $tablica_ucznia;

$tablica_ucznia[0] = "Ewa";
$tablica_ucznia[1] = "Kowalska";
$tablica_ucznia[2] = "17-03-1996";

$tablica_klasy[2] = $tablica_ucznia;

echo $tablica_klasy[1][0]; // powinno wyświetlić
                           // Krzysiek

echo"<br>";
echo"<TABLICE asocjacyjne>";
echo"<br>";
echo '<pre>';
 $classroom = array();
    $student['firstName'] = 'Janek';
    $student['lastName'] = 'Kowalski';
    $student['birthday'] = '15-08-2000';
    $classroom[] = $student;
    $student['firstName'] = 'Mirek';
    $student['lastName'] = 'Nowak';
    $student['birthday'] = '2-11-2001';
    $classroom[] = $student;
    $student['firstName'] = 'Marcin';
    $student['lastName'] = 'Wesel';
    $student['birthday'] = '19-05-1989';
    $classroom[] = $student;
    var_dump($classroom);
    echo '</pre>';
    echo"<br>";
echo"<FOR EACH>";
echo"<br>";

$numbers = array();
// wypełnij dane przy pomocy pętli for
for($i = 0; $i < 10; $i++)
{
    $numbers[] = $i;
}
// użycie pętli foreach na tablicy
foreach($numbers as $number)
{
    // w każdym kolejnym przebiegu następny element tablicy 
    // jest przechowywany w zmiennej $number
    echo $number;
}
echo"<br>";
echo"<BREAK\CONTINUE>";
echo"<br>";
$data = array(1, 2, -3, -1, 2, -3, 2, 2, 1, 3, 4, 5, -2, 4);
$sum = 0;
$negativeNumbers = 0;
for ($i = 0; $i < count($data); $i++)
{
    if ($data[$i] < 0)
    {
        $negativeNumbers++;
        if ($negativeNumbers > 2)
        {
            break;
        }
        continue;
    }
    $sum += $data[$i];
    if ($sum > 10)
    {
        break;
    }
}
echo"<br>";
echo"<data i czas>";
echo"<br>";
$data=date("Y-m-d");
$czas=date("H:i");

echo "Stronę wyświetlono dnia $data o godzinie $czas";
echo"<br>";
$data=date("Y-m-d, H:i", mktime (0,0,0,10,15,1985));

echo $data;
echo"<br>";
echo"<Podsumowanie >";
echo"<br>";
echo"<Zadanie 1 >";
echo"<br>";
function wypisz_dzien_tygodnia() {

    $dzien = date("w");

    switch($dzien){
        case 0:
            echo "Niedziela";
            break;
        case 1:
            echo "Poniedziałek";
            break;
        case 2:
            echo "Wtorek";
            break;
        case 3:
            echo "Środa";
            break;
        case 4:
            echo "Czwartek";
            break;
        case 5:
            echo "Piątek";
            break;
        case 6:
            echo "Sobota";
            break;
    }
}

wypisz_dzien_tygodnia();
echo"<br>";
echo"<Zadanie 2 >";
echo"<br>";

$data_urodzenia = "2005-03-15"; 

$dzis = date("Y-m-d");

$urodzenie = strtotime($data_urodzenia);
$teraz = strtotime($dzis);

$wiek = date("Y", $teraz) - date("Y", $urodzenie);

if (date("md", $teraz) < date("md", $urodzenie)) {
    $wiek--;
}

if ($wiek >= 18) {
    echo "Masz $wiek lat. Jesteś pełnoletni.";
} else {
    echo "Masz $wiek lat. Nie jesteś pełnoletni.";
}
echo "<br>";
echo "<Zadanie 3";
echo "<br>";
echo "<pre>";
 function dni_matki(){

    $dni = array();
    $data = strtotime("2026-05-26"); // Dzień Matki w 2026

    for($i = 0; $i < 10; $i++){

        $dzien = date("w", $data);

        switch($dzien){
            case 0: $dni[] = "Niedziela"; break;
            case 1: $dni[] = "Poniedziałek"; break;
            case 2: $dni[] = "Wtorek"; break;
            case 3: $dni[] = "Środa"; break;
            case 4: $dni[] = "Czwartek"; break;
            case 5: $dni[] = "Piątek"; break;
            case 6: $dni[] = "Sobota"; break;
        }

        $data = strtotime("+1 day", $data);
    }

    return $dni;
}

print_r(dni_matki());



?>