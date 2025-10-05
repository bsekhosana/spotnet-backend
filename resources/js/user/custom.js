window.addEventListener('DOMContentLoaded', event => {

    // Logout on click
    const logoutBtn = document.body.querySelector("#logout-form-btn");
    if (logoutBtn) {
        logoutBtn.addEventListener('click', (event) => {
            event.preventDefault();
            document.getElementById('logout-form').submit();
        });
    }

    // Resend verification email on click
    const verifyResBtn = document.body.querySelector("#verify-resend-btn");
    if (verifyResBtn) {
        verifyResBtn.addEventListener('click', (event) => {
            event.preventDefault();
            document.getElementById('verify-resend').submit();
        });
    }

});