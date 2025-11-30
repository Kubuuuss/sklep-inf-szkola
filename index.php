<?php
session_start();
@$login = $_POST["login"];
@$haslo = $_POST["haslo"];
@$imie = $_POST["imie"];
@$nazwisko = $_POST["nazwisko"];
@$loginmain = $_POST["loginmain"];
@$haslomain = $_POST["haslomain"];
@$komunikat = $_POST["komunikat"];
$conn = mysqli_connect("localhost","root","","shop");
if(!$conn){
echo "Błąd połączenia z bazą danych";
};




if ($loginmain != null && $haslomain != null) {

    $query2 = "SELECT * FROM Uzytkownik WHERE login='$loginmain' AND haslo='$haslomain'";
    $result2 = mysqli_query($conn, $query2);

   
    if(mysqli_num_rows($result2) == 1){
        $user = mysqli_fetch_assoc($result2);

        
        $_SESSION["user_id"] = $user["id"];

        header("Location: page.php");
        exit();
    } else {
        $komunikat = "Błędny login lub hasło";
    }
}

$check = "SELECT login FROM Uzytkownik";
$sprawdz = mysqli_query($conn,$check);
while($seba = mysqli_fetch_array($sprawdz)){
    if($seba[0] == $login ){
         echo "<script>
                alert('Taki użytkownik już istnieje, spróbój ponownie :)');
                window.location.href = 'index.php';
              </script>";;
        exit();
       
    };
};

if($login != null && $haslo != null && $imie != null && $nazwisko != null){
$query = "INSERT INTO  Uzytkownik (imie,nazwisko,login,haslo)
VALUES
('$imie','$nazwisko','$login','$haslo')";
$result = mysqli_query($conn, $query);
}else{
    $komunikat = "Zadne pole nie moze byc puste";
};



mysqli_close($conn);

?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InfoJI</title>
    <link rel="stylesheet" href="style.css"/>
</head>
<body>
    <div class="stars"></div>
<div class="shooting-star"></div>
<div class="shooting-star"></div>
<div class="shooting-star"></div>
<div class="shooting-star"></div>
<div class="shooting-star"></div>


<form class="l" action="#" method="POST">
    <div id="loginpage"  class="login">
        <h1><strong>Logowanie</strong></h1>
        <div class="in">
    Login: <br>
    <input type="text" maxlength="15" class="input" name="loginmain" id=""> <br>
    Hasło: <br>
    <input type="password"  class="input" maxlength="16" name="haslomain" id="">  <br>
    <a onclick="Register()" href="#">Jeśli nie masz konta kliknij tutaj</a> <br>
    <input class="bt" type="submit" value="Zaloguj">
    </div>
    </div>
    </form>

    <form class="r" action="#" method="POST">
    <div id="registerpage" class="register">
         <h1><strong>Rejestracja</strong></h1>
         <div class="in">
    Imię: <br>
    <input type="text" maxlength="20" class="input" name="imie" id=""> <br>
    Nazwisko: <br>
    <input type="text" maxlength="20" class="input" name="nazwisko" id=""> <br>
    Login: <br>
    <input type="text" minlength="8" maxlength="15" class="input" name="login" id=""> <br>
    Hasło: <br>
    <input type="password" minlength="8" maxlength="16" class="input" name="haslo" id="">  <br>
    <input  class="bt" type="submit" value="Zarejestruj"> 
    <p name="komunikat"></p>
    </div>
    </div>
    
</form>





<script src="script.js"></script>
    


</body>
</html>