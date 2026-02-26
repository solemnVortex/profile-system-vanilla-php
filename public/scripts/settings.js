const passwordField = document.getElementById("password");
const passwordFieldConfirm = document.getElementById("confirm-password");

passwordFieldConfirm.addEventListener("input", function () {
  if (this.value !== passwordField.value) {
    this.classList.add("invalid");
    passwordField.classList.add("invalid");
  } else {
    this.classList.remove("invalid");
    passwordField.classList.remove("invalid");
  }
});
