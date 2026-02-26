const employeeCard = document.querySelectorAll(".employee-card");

employeeCard.forEach((card) => {
  card.addEventListener("click", function () {
    window.location.href = `/profilesystemocd/employee?id=${this.dataset.employeeId}&nav=pds&tab=personal`;
  });
});
