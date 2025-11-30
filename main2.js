function Register(){
    document.getElementById("loginpage").style.display="none";
    document.getElementById("registerpage").style.display="block";
}

function Right(){
  document.getElementById("strona2").style.display="block";
  document.getElementById("strona").style.display="none"
}

function Right2(){
  document.getElementById("strona3").style.display="block";
  document.getElementById("strona2").style.display="none"
}

function Right3(){
  document.getElementById("strona4").style.display="block";
  document.getElementById("strona3").style.display="none"
}

function Right4(){
  document.getElementById("strona5").style.display="block";
  document.getElementById("strona4").style.display="none"
}

function Right5(){
  document.getElementById("strona").style.display="block";
  document.getElementById("strona5").style.display="none"
}

function Left(){
  document.getElementById("strona").style.display="none";
  document.getElementById("strona5").style.display="block"
}

function Left5(){
  document.getElementById("strona5").style.display="none";
  document.getElementById("strona4").style.display="block"
}

function Left4(){
  document.getElementById("strona4").style.display="none";
  document.getElementById("strona3").style.display="block"
}

function Left3(){
  document.getElementById("strona3").style.display="none";
  document.getElementById("strona2").style.display="block"
}

function Left2(){
  document.getElementById("strona2").style.display="none";
  document.getElementById("strona").style.display="block"
}

function Koszyk(){
  document.getElementById("koszyk").style.display="block";
}

function Zamknij(){
   document.getElementById("koszyk").style.display="none";
}





function Dropdown() {
  document.getElementById("myDropdown").classList.toggle("show");
}

window.onclick = function(event) {
  if (!event.target.matches('.dropbtn')) {
    var dropdowns = document.getElementsByClassName("dropdown-content");
    var i;
    for (i = 0; i < dropdowns.length; i++) {
      var openDropdown = dropdowns[i];
      if (openDropdown.classList.contains('show')) {
        openDropdown.classList.remove('show');
      }
    }
  }
}


