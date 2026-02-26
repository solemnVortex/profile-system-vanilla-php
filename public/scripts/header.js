document
  .getElementById("account-icon-container")
  .addEventListener("click", function () {
    document
      .getElementById("account-options-container")
      .classList.toggle("show");
  });

document.addEventListener("click", function (e) {
  if (
    e.target.id !== "account-icon-container" &&
    document
      .getElementById("account-options-container")
      .classList.contains("show") &&
    !document.getElementById("account-options-container").contains(e.target)
  ) {
    document
      .getElementById("account-options-container")
      .classList.toggle("show");
  }
});
