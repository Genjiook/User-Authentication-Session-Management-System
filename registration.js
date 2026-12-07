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
document.getElementById("name").required = true;
document.getElementById("password").required = true;
document.getElementById("zip_code").required = true;
document.getElementById("email").required = true;
document.getElementById("male").required = true;
document.getElementById("conditions").required = true;

// length
document.getElementById("email").maxLength = 28;
document.getElementById("name").maxLength = 28;
document.getElementById("name").minLength = 5;
document.getElementById("password").maxLength = 28;
document.getElementById("password").minLength = 7;
document.getElementById("zip_code").maxLength = 5;
document.getElementById("zip_code").minLength = 5;

// pattern
document.getElementById("zip_code").pattern = "^[0-9]+$";
document.getElementById("name").pattern = "^[a-zA-Z]+$";
document.getElementById("email").pattern =
  "^[a-zA-Z0-9_]+@(gmail.com|hotmail.com)$";

function check(e) {
  // name
  document.activeElement.blur();
  let name = document.getElementById("name");
  if (!name.checkValidity() || name.value.length > 12) {
    name.style.border = "3px solid red";
    e.preventDefault();
    if (name.validity.valueMissing) showAlertAfterPaint("Name is required");
    else if (name.validity.patternMismatch)
      showAlertAfterPaint("Name must contain only letters");
    else if (name.value.length <= 5)
      showAlertAfterPaint("Name must be 5 or more characters");
    else if (name.value.length >= 12)
      showAlertAfterPaint("Name must be 12 or less characters");
    return;
  } else {
    document.getElementById("name").style.border = "";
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

  // zip code
  let zip = document.getElementById("zip_code");
  if (!zip.checkValidity()) {
    zip.style.border = "3px solid red";
    e.preventDefault();
    if (zip.validity.valueMissing) showAlertAfterPaint("ZIP code is required");
    else if (zip.validity.patternMismatch)
      showAlertAfterPaint("ZIP code must contain only numbers");
    else if (zip.validity.tooShort || zip.validity.tooLong)
      showAlertAfterPaint("ZIP code must be 5 digits");
    return;
  } else {
    document.getElementById("zip_code").style.border = "";
  }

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

  // sex
  let male = document.getElementById("male");
  if (!male.checkValidity()) {
    e.preventDefault();
    showAlertAfterPaint("Please select a sex");
    return;
  }

  // conditions
  let conditions = document.getElementById("conditions");
  if (!conditions.checkValidity()) {
    e.preventDefault();
    showAlertAfterPaint("Terms and conditions not accepted");
  }
}
