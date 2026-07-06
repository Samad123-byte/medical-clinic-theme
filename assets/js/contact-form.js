document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("clinic-contact-form");
    if (!form) return;

    const msgBox = document.getElementById("clinic-form-message");
    const btn = document.getElementById("clinic-submit-btn");

    let hideTimer = null;

    function showMessage(text, type) {
        clearTimeout(hideTimer);

        msgBox.textContent = text;
        msgBox.className = "clinic-form-message " + type + " show";

        // Scroll smoothly to the message box
        msgBox.scrollIntoView({ behavior: "smooth", block: "center" });

        // Auto-hide after 2 seconds
        hideTimer = setTimeout(function () {
            msgBox.classList.remove("show");
        }, 2000);
    }

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        btn.disabled = true;
        btn.textContent = "Sending...";

        const formData = new FormData(form);
        formData.append("action", "clinic_submit_contact_form");

        fetch(clinicContactForm.ajaxUrl, {
            method: "POST",
            body: formData
        })
            .then(function (res) {
                return res.json();
            })
            .then(function (data) {
                btn.disabled = false;
                btn.textContent = "Send Message";

                if (data.success) {
                    showMessage(data.data.message, "success");
                    form.reset();
                } else {
                    showMessage(data.data.message, "error");
                }
            })
            .catch(function () {
                btn.disabled = false;
                btn.textContent = "Send Message";
                showMessage("Something went wrong. Please try again.", "error");
            });
    });

});