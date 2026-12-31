
document.addEventListener("DOMContentLoaded", function () {

    const roleSelect = document.getElementById("role");
    const emailGroup = document.getElementById("emailGroup");
    const emailInput = document.getElementById("email");

    function updateRegistrationForm() {

        const selectedRole = roleSelect.value;

        if (selectedRole === "teacher" || selectedRole === "parent") {

            emailGroup.style.display = "block";
            emailInput.required = true;

        } else {

            emailGroup.style.display = "none";
            emailInput.required = false;
            emailInput.value = "";

        }
    }

    // Jalankan semasa halaman dibuka
    updateRegistrationForm();

    // Jalankan apabila jenis pengguna berubah
    roleSelect.addEventListener("change", updateRegistrationForm);

});
