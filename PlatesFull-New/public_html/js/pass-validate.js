
var myInput = document.getElementById("customerPassword");
var letter = document.getElementById("letter");
var capital = document.getElementById("capital");
var number = document.getElementById("number");
var length = document.getElementById("length");

// When the user clicks on the password field, show the message box
myInput.onfocus = function() {
document.getElementById("pwdmsg").style.display = "block";
}

// When the user clicks outside of the password field, hide the message box
myInput.onblur = function() {
document.getElementById("pwdmsg").style.display = "none";
}

// When the user starts to type something inside the password field
myInput.onkeyup = function() {
    // Validate lowercase letters
    var lowerCaseLetters = /[a-z]/g;
    if(myInput.value.match(lowerCaseLetters)) {
    letter.classList.remove("invalid");
    letter.classList.add("valid");
    } else {
    letter.classList.remove("valid");
    letter.classList.add("invalid");
    }
    
    // Validate capital letters
    var upperCaseLetters = /[A-Z]/g;
    if(myInput.value.match(upperCaseLetters)) {
    capital.classList.remove("invalid");
    capital.classList.add("valid");
    } else {
    capital.classList.remove("valid");
    capital.classList.add("invalid");
    }
    
    // Validate numbers
    var numbers = /[0-9]/g;
    if(myInput.value.match(numbers)) {
    number.classList.remove("invalid");
    number.classList.add("valid");
    } else {
    number.classList.remove("valid");
    number.classList.add("invalid");
    }
    
    // Validate length
    if(myInput.value.length >= 12) {
    length.classList.remove("invalid");
    length.classList.add("valid");
    } else {
    length.classList.remove("valid");
    length.classList.add("invalid");
    }
}

function checkPassword() {
    var y = document.getElementById("customerPassword").value;
    if (y.length < 12) {
      document.getElementById("passwordErr").innerHTML = "Password must contain minimum of 12 characters !!";
      return false;
    } else if (y.search(/[a-z]/) < 0) {
      document.getElementById("passwordErr").innerHTML = "Password must contain atleast one lower case letter !!";
      return false;
    } else if(y.search(/[A-Z]/) < 0) {
      document.getElementById("passwordErr").innerHTML = "Password must contain atleast one upper case letter !!";
      return false;
    } else  if (y.search(/[0-9]/) < 0) {
      document.getElementById("passwordErr").innerHTML = "Password must contain atleast one number !!";
      return false;
    } else {
        return true;
    }
}
