
const togglePassword = document.getElementById("togglePassword");
const passwordInput = document.getElementById("password");
const eyeIcon = document.getElementById("eyeIcon");

if (togglePassword && passwordInput && eyeIcon) {
    togglePassword.addEventListener("click", function () {

        const isPassword = passwordInput.type === "password";

        passwordInput.type = isPassword ? "text" : "password";

        eyeIcon.classList.toggle("fa-eye", !isPassword);
        eyeIcon.classList.toggle("fa-eye-slash", isPassword);

        togglePassword.setAttribute(
            "aria-label",
            isPassword ? "Sembunyikan kata laluan" : "Papar kata laluan"
        );
    });
}
