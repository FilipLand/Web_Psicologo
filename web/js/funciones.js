// Este IIFE agrupa todo el JavaScript para no crear variables globales innecesarias.
(() => {
    // Las claves y elementos siguientes enlazan el código con partes concretas del HTML.
    const preferenceKey = "consulta-cookie-preference-v1";
    const cookieBanner = document.getElementById("cookie-banner");
    let cookieSettingsTrigger = null;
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
        // Inerte impide que el resto de la pagina reciba foco o interactue mientras el dialogo esta abierto.
        const setCookieBackgroundInert = (isInert) => {
            Array.from(document.body.children).forEach((element) => {
                if (element === cookieBanner) return;
                if (isInert) {
                    element.setAttribute("inert", "");
                } else {
                    element.removeAttribute("inert");
                }
            });
        };

        const closeCookieBanner = () => {
            cookieBanner.hidden = true;
            setCookieBackgroundInert(false);
            if (cookieSettingsTrigger && cookieSettingsTrigger.isConnected) {
                cookieSettingsTrigger.focus();
            } else {
                const pageHeading = document.querySelector("#contenido h1");
                if (pageHeading) pageHeading.focus();
            }
            cookieSettingsTrigger = null;
        };

        let preference = null;
        // El navegador puede bloquear el almacenamiento; por eso la lectura se protege con try/catch.
        try {
            preference = window.localStorage.getItem(preferenceKey);
        } catch (error) {
            console.warn("No se pudo leer la preferencia de cookies del navegador.", error);
        }

        if (preference !== "accepted" && preference !== "rejected") {
            cookieBanner.hidden = false;
            setCookieBackgroundInert(true);
            cookieBanner.querySelector("[data-cookie-choice='reject']").focus();
        }

        cookieBanner.querySelectorAll("[data-cookie-choice]").forEach((button) => {
            button.addEventListener("click", () => {
                const choice = button.dataset.cookieChoice;
                if (choice !== "accept" && choice !== "reject") return;
                try {
                    window.localStorage.setItem(preferenceKey, choice === "accept" ? "accepted" : "rejected");
                    closeCookieBanner();
                } catch (error) {
                    console.error("No se pudo guardar la preferencia de cookies. El panel permanecerá disponible.", error);
                    let storageError = document.getElementById("cookie-storage-error");
                    if (!storageError) {
                        storageError = document.createElement("p");
                        storageError.id = "cookie-storage-error";
                        storageError.className = "form-status";
                        storageError.setAttribute("role", "alert");
                        cookieBanner.querySelector(".cookie-copy").appendChild(storageError);
                    }
                    storageError.textContent = "No se pudo guardar tu elección en este navegador. Cierra el aviso y vuelve a elegir más tarde.";
                }
            });
        });

        cookieBanner.querySelector("[data-cookie-dismiss]").addEventListener("click", closeCookieBanner);

        // Cualquier enlace de preferencias vuelve a mostrar el mismo aviso sin perder la eleccion guardada.
        document.querySelectorAll("[data-cookie-settings]").forEach((button) => {
            button.addEventListener("click", (event) => {
                event.preventDefault();
                cookieSettingsTrigger = event.currentTarget;
                cookieBanner.hidden = false;
                setCookieBackgroundInert(true);
                cookieBanner.querySelector("[data-cookie-choice='reject']").focus();
            });
        });

        cookieBanner.addEventListener("keydown", (event) => {
            if (event.key === "Escape") {
                event.preventDefault();
                closeCookieBanner();
                return;
            }

            if (event.key !== "Tab") return;
            // Mantiene el foco dentro del dialogo con Tab y Shift+Tab.
            const focusable = cookieBanner.querySelectorAll("a[href], button:not([disabled])");
            const first = focusable[0];
            const last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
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
        // Limpia errores previos antes de comprobar o editar el contenido del formulario.
        const clearFormStatus = () => {
            formStatus.removeAttribute("data-state");
            formStatus.textContent = "";
        };

        const updateFieldError = (field) => {
            const error = document.getElementById(`${field.id}-error`);
            if (!error) return;

            if (field.validity.valid) {
                field.removeAttribute("aria-invalid");
                error.hidden = true;
                error.textContent = "";
                return;
            }

            field.setAttribute("aria-invalid", "true");
            if (field.validity.valueMissing) {
                error.textContent = field.type === "checkbox"
                    ? "Marca esta casilla para continuar."
                    : "Completa este campo obligatorio.";
            } else if (field.validity.tooShort) {
                error.textContent = `Introduce al menos ${field.minLength} caracteres.`;
            } else if (field.validity.typeMismatch && field.type === "email") {
                error.textContent = "Introduce una dirección de correo válida, por ejemplo nombre@dominio.com.";
            } else {
                error.textContent = "Revisa el valor introducido.";
            }
            error.hidden = false;
        };

        form.addEventListener("invalid", (event) => {
            clearFormStatus();
            updateFieldError(event.target);
        }, true);

        const handleFormChange = (event) => {
            clearFormStatus();
            if (event.target.matches("[aria-invalid='true']")) {
                updateFieldError(event.target);
            }
        };

        form.addEventListener("input", handleFormChange);
        form.addEventListener("change", handleFormChange);
        form.addEventListener("submit", (event) => {
            event.preventDefault();
            clearFormStatus();

            // reportValidity muestra los errores nativos y comprueba las reglas definidas en el HTML.
            if (!form.reportValidity()) return;

            formStatus.dataset.state = "notice";
            formStatus.textContent = "La web es una maqueta: no se ha enviado ni guardado ningún dato. Configura primero un canal seguro y la información legal del responsable.";
        });
        form.querySelector('button[type="submit"]').disabled = false;
    }

    // Permite aplicar estilos de navegación móvil solo cuando JavaScript está disponible.
    document.documentElement.classList.add("js-enabled");
})();