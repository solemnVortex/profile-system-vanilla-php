document.querySelectorAll("p").forEach((p) => {
  if (p.textContent.includes("N/A")) {
    p.classList.add("n-a");
  }
});

document.querySelectorAll(".pds-control > button").forEach((btn) => {
  btn.addEventListener("click", function () {
    const searchParams = new URLSearchParams(window.location.search);
    searchParams.set("tab", this.dataset.tabName);

    window.location.href = "employee?" + searchParams.toString();
  });
});

document.querySelectorAll("a[data-link-name]").forEach((link) => {
  link.addEventListener("click", function (e) {
    e.preventDefault();

    const searchParams = new URLSearchParams(window.location.search);
    searchParams.set("nav", this.dataset.linkName);

    if (searchParams.get("nav") !== "pds") {
      searchParams.delete("tab");
    } else {
      searchParams.set("tab", "personal");
    }

    window.location.href = "employee?" + searchParams.toString();
  });
});

document
  .getElementById("add-file-button")
  ?.addEventListener("click", function () {
    if (document.getElementById("add-files-input").value === "") {
      document.getElementById("files-selected").textContent =
        "No Files Selected";
    }
    document.getElementById("file-dialog").showModal();
  });

document
  .getElementById("add-files-input")
  ?.addEventListener("change", function () {
    const selectedFiles = document.getElementById("files-selected");
    const ol = document.createElement("ol");

    selectedFiles.innerHTML = "";

    if (this.files.length > 50) {
      alert("You can only upload a maximum of 50 files.");
      this.value = "";
      return;
    }

    let bytes = 0;
    let filesIncluded = [];
    let exceeded = false;

    Array.from(this.files).forEach((file) => {
      bytes += file.size;
      if (bytes <= (100 * 1024 * 1024).toFixed(2)) {
        filesIncluded.push(file);
      } else {
        exceeded = true;
        return;
      }
    });

    if (exceeded) {
      alert(
        "Total file size exceeded 100MB. Files under the total limit will retain."
      );
    }

    filesIncluded.forEach((file) => {
      const li = document.createElement("li");
      li.textContent = file.name;
      ol.appendChild(li);
    });

    document
      .getElementById("add-file-form")
      .addEventListener("submit", function (e) {
        document.querySelector(
          "#add-file-form button[type='submit']"
        ).disabled = true;

        document.getElementById("loader-container").showModal();
        preventCancelLoader(true);

        e.preventDefault();
        const formData = new FormData();
        const csrf_token = document.getElementById("file_csrf").value;
        const employeeId = document.getElementById("file_emp_id").value;
        formData.set("csrf_token", csrf_token);
        formData.set("employee_id", employeeId);

        for (let i = 0; i < filesIncluded.length; i++) {
          formData.append("employee_files[]", filesIncluded[i]);
        }

        fetch(`/profilesystemocd/add-files?nav=${this.dataset.navName}`, {
          method: "POST",
          body: formData,
        }).finally(() => {
          window.location.reload();

          document.getElementById("loader-container").close();

          document.querySelector(
            "#add-file-form button[type='submit']"
          ).disabled = false;
        });
      });

    selectedFiles.appendChild(ol);
  });

document.getElementById("cancel-file")?.addEventListener("click", function () {
  document.getElementById("file-dialog").close();
  document.getElementById("add-files-input").value = "";
  document.getElementById("files-selected").innerHTML = "";
});

document.querySelectorAll(".flash-message > p")?.forEach((p, i) => {
  p.style.animation = `fadeOut 2s ease ${i + 2}s forwards`;
  p.addEventListener("animationend", function () {
    this.remove();
  });
});

document.querySelectorAll(".pdf-file")?.forEach((file) => {
  file.addEventListener("click", function () {
    const params = new URLSearchParams(window.location.search);
    const id = params.get("id");
    const folder = params.get("nav");
    let filename = "";

    Array.from(this.children).forEach((child) => {
      if (child.nodeName === "P") {
        filename = child.textContent;
      }
    });

    window.open(
      `/profilesystemocd/pdf-file?filename=${filename}&id=${id}&folder=${folder}`
    );
  });
});

function preventCancelLoader(isOpen) {
  document.body.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && isOpen) {
      event.preventDefault();

      document.getElementById("loader-container").showModal();
    }
  });
}

document.getElementById("export-btn")?.addEventListener("click", (e) => {
  window.location = `export?id=${e.target.dataset.employeeId}`;
});

document
  .getElementById("sorting-button")
  .addEventListener("click", function () {
    const searchParams = new URLSearchParams(window.location.search);

    if (searchParams.get("order")) {
      searchParams.delete("order", "desc");
    } else {
      searchParams.set("order", "desc");
    }

    window.location.href = "employee?" + searchParams.toString();
  });
