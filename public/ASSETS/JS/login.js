const login_form = document.getElementById("login_form");
const input_name = document.getElementById("input_admin_name");
const input_password = document.getElementById( "input_admin_password");
const login_error = document.getElementById("login_error");
const submit_button = document.getElementById("submit_button");

function clear_login_error() {

    login_error.hidden = true;
    login_error.textContent = "";

    input_name.classList.remove("input_error");
    input_password.classList.remove("input_error");

    input_name.removeAttribute("aria-invalid");
    input_password.removeAttribute("aria-invalid");
}

function show_login_error(message, invalid_fields = false) {

    login_error.textContent = message;
    login_error.hidden = false;

    if (invalid_fields) {

        input_name.classList.add("input_error");
        input_password.classList.add("input_error");

        input_name.setAttribute("aria-invalid", "true");
        input_password.setAttribute("aria-invalid", "true");
    }
}


input_name.addEventListener("input", clear_login_error);
input_password.addEventListener("input", clear_login_error);

login_form.addEventListener("submit", async (e) => {

    e.preventDefault();

    if (submit_button.disabled) return;
    clear_login_error();

    const data_login = new FormData(login_form);

    submit_button.disabled = true;
    submit_button.textContent = "Iniciando sesión...";

    try {

        const response = await fetch(login_form.action, {
            method: "POST",
            headers: {"Accept": "application/json"},
            body: data_login
        });

        const content_type = response.headers.get("content-type");

        if (!content_type?.includes("application/json")) {
            throw new Error(
                `Respuesta inesperada del servidor. HTTP ${response.status}`
            );
        }

        const data = await response.json();

        if (response.ok && data.success === true) {
            window.location.replace("/admin");
            return;
        }

        show_login_error(

            data.message || "No se pudo iniciar sesión.",
            response.status === 401 || response.status === 400
        );

    } catch (error) {

        console.error("Error de inicio de sesión:", error);

        show_login_error(
            "No se pudo comunicar correctamente con el servidor."
        );

    } finally {

        submit_button.disabled = false;
        submit_button.textContent = "Iniciar sesión";
    }
});