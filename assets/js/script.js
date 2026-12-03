document.querySelectorAll(".needs-validation").forEach(function (form) {
    form.addEventListener("submit", function (event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        form.classList.add("was-validated");
    });
});

document.querySelectorAll(".auto-hide").forEach(function (alertBox) {
    setTimeout(function () {
        alertBox.remove();
        if (window.history.replaceState) {
            window.history.replaceState(null, "", "index.php");
        }
    }, 4000);
});

document.querySelectorAll("[data-bs-dismiss='alert']").forEach(function (btn) {
    btn.addEventListener("click", function () {
        btn.closest(".alert").remove();
    });
});
