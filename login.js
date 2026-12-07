// adding the event to the form itself so we make sure the validation has been done 100%
let form = document.getElementById("myform");
form.addEventListener("submit", check);

// timing so the red color happens before the alert
function showAlertAfterPaint(msg) {
  requestAnimationFrame(function () {
    setTimeout(function () {
      alert(msg);
    }, 0);
  });
}

// required
document.getElementById("email").required = true;
document.getElementById("password").required = true;

// length
document.getElementById("email").maxLength = 28;
document.getElementById("password").maxLength = 28;
document.getElementById("password").minLength = 7;

// pattern
document.getElementById("email").pattern =
  "^[a-zA-Z0-9_]+@(gmail.com|hotmail.com)$";

function check(e) {
  // email
  let email = document.getElementById("email");
  if (!email.checkValidity()) {
    email.style.border = "3px solid red";
    e.preventDefault();
    if (email.validity.valueMissing) showAlertAfterPaint("Email is required");
    else if (email.validity.patternMismatch)
      showAlertAfterPaint("Invalid email format");
    return;
  } else {
    document.getElementById("email").style.border = "";
  }

  // password
  let password = document.getElementById("password");
  if (!password.checkValidity() || password.value.length > 12) {
    password.style.border = "3px solid red";
    e.preventDefault();
    if (password.validity.valueMissing)
      showAlertAfterPaint("Password is required");
    else if (password.value.length <= 7)
      showAlertAfterPaint("Password must be 7 or more characters");
    else if (password.value.length >= 12)
      showAlertAfterPaint("Password must be 12 or less characters");
    return;
  } else {
    document.getElementById("password").style.border = "";
  }
}
