const menuToggle = document.querySelector(".menu-toggle");

const navigation = document.querySelector(".main-navigation");

menuToggle.addEventListener("click", function(){

    navigation.classList.toggle("active");

});

const faqItems = document.querySelectorAll(".faq-item");

faqItems.forEach(item => {

    const button = item.querySelector(".faq-question");

    button.addEventListener("click", () => {

        item.classList.toggle("active");

    });

});


document.addEventListener("DOMContentLoaded", function () {

    const msg = document.getElementById("contact-success-message");

    if (msg) {

        // hide after 2 seconds
        setTimeout(() => {
            msg.style.display = "none";
        }, 2000);

        // remove ?contact=success from URL so refresh won't show it again
        if (window.history.replaceState) {
            const url = new URL(window.location);
            url.searchParams.delete("contact");
            window.history.replaceState({}, document.title, url.pathname);
        }
    }

});

document.addEventListener("DOMContentLoaded", function () {

    const success = document.querySelector(".success-message");

    if (success) {

        setTimeout(function () {

            success.style.transition = "0.4s";
            success.style.opacity = "0";

            setTimeout(function () {

                success.remove();

                history.replaceState({}, "", window.location.pathname);

            }, 400);

        }, 2000);

    }

});