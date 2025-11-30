<?php
session_start();

$usluga1 = "Tworzenie stron internetowych";
$cena1 = 500.59;
$czas1 = "30 dni";

$usluga2 = "Administracja sieciami komputerowymi";
$cena2 = 250;
$czas2 = "12 dni";

$usluga3 = "Serwis komputerowy";
$cena3 = 50;
$czas3 = "2 godziny";

$usluga4 = "Hosting i zarządzanie serwerami";
$cena4 = 280.99;
$czas4 = "60 dni";

$usluga5 = "Tworzenie oprogramowania na zamówienie";
$cena5 = 312.99;
$czas5 = "90 dni";

$FK = $_SESSION["user_id"];

if(!isset($_SESSION["user_id"])){
    header("Location: index.php"); 
    exit();
};


$conn = mysqli_connect("localhost","root","","shop");
if(!$conn){
    echo "Błąd połączenia";
};

$user_id = $_SESSION["user_id"];

$query = "SELECT imie, login FROM Uzytkownik WHERE id='$user_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if(isset($_POST["service1"])){

    $outputquery = "INSERT INTO Uslugi (cena, nazwa, czas, id_FK)
                    VALUES ('$cena1', '$usluga1', '$czas1', $FK)";

    mysqli_query($conn, $outputquery);

    header("Location: page.php?added=1");
    exit();
};

if(isset($_POST["service2"])){
     $outputquery2 = "INSERT INTO Uslugi (cena, nazwa, czas, id_FK)
                    VALUES ('$cena2', '$usluga2', '$czas2', $FK)";
                     mysqli_query($conn, $outputquery2);

    header("Location: page.php?added=1");
    exit();
};

if(isset($_POST["service3"])){
     $outputquery3 = "INSERT INTO Uslugi (cena, nazwa, czas, id_FK)
                    VALUES ('$cena3', '$usluga3', '$czas3', $FK)";
                     mysqli_query($conn, $outputquery3);

    header("Location: page.php?added=1");
    exit();
};

if(isset($_POST["service4"])){
     $outputquery4 = "INSERT INTO Uslugi (cena, nazwa, czas, id_FK)
                    VALUES ('$cena4', '$usluga4', '$czas4', $FK)";
                     mysqli_query($conn, $outputquery4);

    header("Location: page.php?added=1");
    exit();
};

if(isset($_POST["service5"])){
     $outputquery5 = "INSERT INTO Uslugi (cena, nazwa, czas, id_FK)
                    VALUES ('$cena5', '$usluga5', '$czas5', $FK)";
                     mysqli_query($conn, $outputquery5);

    header("Location: page.php?added=1");
    exit();
};
if(isset($_POST["bt"])){
     $outputquery6 = "DELETE FROM Uslugi WHERE id_FK = $FK";
                     mysqli_query($conn, $outputquery6);

    header("Location: page.php?added=1");
    exit();
};
};

    





?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>main</title>
    <link rel="stylesheet" href="web2.css"/>
</head>
<body>
    <div class="stars"></div>
<div class="shooting-star"></div>
<div class="shooting-star"></div>
<div class="shooting-star"></div>
<div class="shooting-star"></div>
<div class="shooting-star"></div>

    <header>
        <h1 class="witanie">Witaj użytkowniku <?php echo $user["imie"] ?></h1>
        <div class="dropdown">
        <img onclick="Dropdown()" class="dropbtn" src="src/menu.png" alt="">
        <div id="myDropdown" class="dropdown-content">
        <a onclick="Koszyk()">Koszyk</a>
        <a href="index.php">Wyloguj</a>
    </div>
        </div>
    </header>
        <div id="koszyk" class="koszyk">
            <center>
            <h1>Koszyk</h1><br>
             <form action="#" method="POST">
                            <input type="submit" class="btusun" name="bt" value="Wyczyść koszyk">
                        </form>
                <table>
                    <tr>
                        <th>Nazwa</th>
                        <th>Cena</th>
                        <th>Czas</th>
                    </tr>
                <?php
                        $query3 = "SELECT nazwa,cena,czas FROM uslugi WHERE id_FK = $FK";
                        $end = mysqli_query($conn,$query3);

                        while($row = mysqli_fetch_assoc($end)){
                            echo "<tr>"."<td>".$row["nazwa"]."</td>"."<td>".$row["cena"]."zł"."</td>"."<td>".$row["czas"]."</td>"."</tr>";
                           @$suma += (float)$row["cena"];
                        };
                            echo "<tr><td colspan='3'>Łączna cena: ".round(@$suma, 2)."zł</td></tr>";

                    mysqli_close($conn);
                    ?>
                   
                   
                    </table>
                    <button class="bt11" onclick="Zamknij()">Zamknij</button>
                    </center>
                    </div>
    <main>
            <div class="strona" id="strona">
                 <form action="#" method="POST">
                <img src="src/strona1.jpg" alt="">
                <h3><?php echo $usluga1 ?> <br> (frontend, backend, CMS) </h3>
                <h4>Cena: <?php echo $cena1 ?>zł </h4>
                <h4>Czas wykonania: <?php echo $czas1 ?></h4>
                <input class="bt" type="submit" name="service1" value="Dodaj do koszyka"/>
                 </form>
                   <button onclick="Left()" class="bt"><-</button>
                 <button onclick="Right()" class="bt">-></button>
            </div>
               
                
             <div class="strona2" id="strona2">
                 <form action="#" method="POST">
                <img src="src/strona2.jpg" alt="">
                <h3><?php echo $usluga2 ?> <br> (obluga sieci) </h3>
                <h4>Cena: <?php echo $cena2 ?>zł </h4>
                <h4>Czas wykonania: <?php echo $czas2 ?></h4>
                <input class="bt" type="submit" name="service2" value="Dodaj do koszyka"/>
                 </form>
                 <button type="button" onclick="Left2()" class="bt"><-</button>
                  <button type="button" onclick="Right2()" class="bt">-></button>
            </div>

             <div class="strona3" id="strona3">
                 <form action="#" method="POST">
                <img src="src/strona3.jpeg" alt="">
                <h3><?php echo $usluga3 ?> <br> (Naprawa sprzętu typu PC, telefony) </h3>
                <h4>Cena: <?php echo $cena3 ?>zł </h4>
                <h4>Czas wykonania: <?php echo $czas3 ?></h4>
                <input class="bt" type="submit" name="service3" value="Dodaj do koszyka"/>
                 </form>
                 <button type="button" onclick="Left3()" class="bt"><-</button>
                  <button type="button" onclick="Right3()" class="bt">-></button>
            </div>

             <div class="strona4" id="strona4">
                 <form action="#" method="POST">
                <img src="src/strona4.png" alt="">
                <h3><?php echo $usluga4 ?> <br> (frontend, backend, CMS) </h3>
                <h4>Cena: <?php echo $cena4 ?>zł </h4>
                <h4>Czas wykonania: <?php echo $czas4 ?></h4>
                <input class="bt" type="submit" name="service4" value="Dodaj do koszyka"/>
                 </form>
                 <button type="button" onclick="Left4()" class="bt"><-</button>
                  <button type="button" onclick="Right4()" class="bt">-></button>
            </div>

             <div class="strona5" id="strona5">
                 <form action="#" method="POST">
                <img src="src/strona5.jpg" alt="">
                <h3><?php echo $usluga5 ?> <br> (frontend, backend, CMS) </h3>
                <h4>Cena: <?php echo $cena5 ?>zł </h4>
                <h4>Czas wykonania: <?php echo $czas5 ?></h4>
                <input class="bt" type="submit" name="service5" value="Dodaj do koszyka"/>
                 </form>
                 <button type="button" onclick="Left5()" class="bt"><-</button>
                  <button type="button" onclick="Right5()" class="bt">-></button>
            </div>


     
    </main>

                    
</body>

<script src="main2.js"></script>
</html>