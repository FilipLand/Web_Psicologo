(() => {
    const preferenceKey = "consulta-cookie-preference-v1";
    const cookieBanner = document.getElementById("cookie-banner");
    const navToggle = document.querySelector(".nav-toggle");
    const navigation = document.getElementById("primary-navigation");
    const form = document.getElementById("contact-form");
    const formStatus = document.getElementById("form-status");
    const year = document.getElementById("current-year");

    // Actualiza el año automáticamente para no tener que editar el pie cada enero.
    if (year) {
        year.textContent = String(new Date().getFullYear());
    }

    // La preferencia se guarda en este navegador; no se activan cookies opcionales en la maqueta.
    if (cookieBanner) {
        let preference = null;
        try {
            preference = window.localStorage.getItem(preferenceKey);
        } catch (error) {
            console.warn("No se pudo leer la preferencia de cookies del navegador.", error);
        }

        if (preference !== "accepted" && preference !== "rejected") {
            cookieBanner.hidden = false;
        }

        cookieBanner.querySelectorAll("[data-cookie-choice]").forEach((button) => {
            button.addEventListener("click", () => {
                const choice = button.dataset.cookieChoice;
                if (choice !== "accept" && choice !== "reject") return;
                try {
                    window.localStorage.setItem(preferenceKey, choice === "accept" ? "accepted" : "rejected");
                    cookieBanner.hidden = true;
                } catch (error) {
                    console.error("No se pudo guardar la preferencia de cookies. El panel permanecerá disponible.", error);
                    cookieBanner.querySelector(".cookie-copy").setAttribute("aria-live", "polite");
                    cookieBanner.querySelector(".cookie-copy").insertAdjacentHTML(
                        "beforeend",
                        '<p class="form-status" role="status">No se pudo guardar tu elección en este navegador. Puedes cerrar esta ventana y volver a elegir más tarde.</p>'
                    );
                }
            });
        });

        document.querySelectorAll("[data-cookie-settings]").forEach((button) => {
            button.addEventListener("click", (event) => {
                event.preventDefault();
                cookieBanner.hidden = false;
                cookieBanner.querySelector("[data-cookie-choice='reject']").focus();
            });
        });
    }

    // Mantiene el menú móvil operable por teclado y lo cierra al elegir un destino.
    if (navToggle && navigation) {
        navToggle.addEventListener("click", () => {
            const isExpanded = navToggle.getAttribute("aria-expanded") === "true";
            navToggle.setAttribute("aria-expanded", String(!isExpanded));
            navToggle.querySelector(".sr-only").textContent = isExpanded
                ? "Abrir menú de navegación"
                : "Cerrar menú de navegación";
            navigation.querySelector(".nav-list").classList.toggle("is-open", !isExpanded);
        });

        navigation.querySelectorAll(".nav-list a").forEach((link) => {
            link.addEventListener("click", () => {
                navToggle.setAttribute("aria-expanded", "false");
                navToggle.querySelector(".sr-only").textContent = "Abrir menú de navegación";
                navigation.querySelector(".nav-list").classList.remove("is-open");
            });
        });

        document.addEventListener("keydown", (event) => {
            if (event.key === "Escape" && navToggle.getAttribute("aria-expanded") === "true") {
                navToggle.setAttribute("aria-expanded", "false");
                navToggle.querySelector(".sr-only").textContent = "Abrir menú de navegación";
                navigation.querySelector(".nav-list").classList.remove("is-open");
                navToggle.focus();
            }
        });
    }

    // El formulario valida los campos, pero avisa que el envío real aún no está configurado.
    if (form && formStatus) {
        const clearFormStatus = () => {
            formStatus.removeAttribute("data-state");
            formStatus.textContent = "";
        };

        form.addEventListener("input", clearFormStatus);
        form.addEventListener("change", clearFormStatus);
        form.addEventListener("submit", (event) => {
            event.preventDefault();
            clearFormStatus();

            if (!form.reportValidity()) return;

            formStatus.dataset.state = "error";
            formStatus.textContent = "La web es una maqueta: no se ha enviado ni guardado ningún dato. Configura primero un canal seguro y la información legal del responsable.";
        });
        form.querySelector('button[type="submit"]').disabled = false;
    }

    // Permite aplicar estilos de navegación móvil solo cuando JavaScript está disponible.
    document.documentElement.classList.add("js-enabled");
})();