console.log("User website loaded");

/* ------------------------------ Navbar Fixed ------------------------------ */
window.addEventListener("scroll", function () {

    const header = document.querySelector("header");

    if (!header) return;

    const fixedNav = header.offsetTop;

    if (window.scrollY > fixedNav) {
        header.classList.add("navbar-fixed");
    } else {
        header.classList.remove("navbar-fixed");
    }

});


/* ------------------------------ Hamburger ------------------------------ */
const hamburger = document.querySelector("#hamburger");
const navMenu = document.querySelector("#nav-menu");

if (hamburger && navMenu) {

    hamburger.addEventListener("click", function () {

        hamburger.classList.toggle("hamburger-active");
        navMenu.classList.toggle("hidden");

    });

}
