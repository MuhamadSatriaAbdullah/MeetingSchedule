const passwordInput = document.getElementById("password");

const togglePassword = document.getElementById("togglePassword");

togglePassword.addEventListener("click", () => {
    const isPassword =
        passwordInput.type === "password";
    passwordInput.type =
        isPassword ? "text" : "password";
    togglePassword.classList.toggle("show");
});
console.log(passwordInput);
console.log(togglePassword);
const confirmpasswordInput = document.getElementById("confirm_password");

const toggleconfirmPassword = document.getElementById("toggleconfirmPassword");

toggleconfirmPassword.addEventListener("click", () => {
    const isconfirmPassword =
        confirmpasswordInput.type === "password";
    confirmpasswordInput.type = isconfirmPassword ? "text" : "password";
    toggleconfirmPassword.classList.toggle("show");
});
console.log(confirmpasswordInput);
console.log(toggleconfirmPassword);