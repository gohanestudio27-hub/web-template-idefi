const editable_elements = document.querySelectorAll('[data-edit]:not([data-edit-mode="map"])');

const text_types = new Set([
    "text",
    "textarea",
    "email",
    "tel",
    "url",
    "number",
    "time",
    "date"
]);


// Resize input according to its content.

function resize_input(input, measure) {

    measure.textContent = input.value || "Ingresa el nombre de tu negocio";

    input.style.width = Math.max(
        50,
        Math.ceil(measure.getBoundingClientRect().width) + 10
    ) + "px";

}



function synchronize_text_fields(element, value) {

    document.querySelectorAll("[data-edit]").forEach((other) => {

        if (
            other !== element &&
            other.dataset.edit === element.dataset.edit &&
            text_types.has(other.dataset.editType) &&
            !other.classList.contains("is_editing")
        ) {

            other.textContent = value;

            other.classList.toggle("empty_edit", value === "");

        }

    });

}

// edit elements in with php

function element_editing(element, value){

    element = element.dataset.edit;

    fetch('/edit_element',{
        method: 'POST',
        headers: { 'content-Type': 'application/json'},
        body: JSON.stringify({'file' : element, 'new_value' : value})
    })

}




// Text editing system.

function edit_text(element) {

    if (element.classList.contains("is_editing")) return;

    const type = element.dataset.editType;
    const current_value = element.textContent.trim();
    const current_height = element.getBoundingClientRect().height;

    const input = document.createElement(
        type === "textarea" ? "textarea" : "input"
    );

    if (type !== "textarea") {
        input.type = type;
    }

    input.value = current_value;
    input.className = "inline_edit_input";

    input.setAttribute(
        "aria-label",
        element.getAttribute("aria-label") || element.dataset.edit
    );

    if (type === "textarea") {
        input.style.minHeight = Math.max(current_height, 60) + "px";
    }

    element.classList.add("is_editing");
    element.replaceChildren(input);


    // Dynamic input width.

    let measure = null;

    if (["text", "email", "tel", "url", "number"].includes(type)) {

        measure = document.createElement("span");

        measure.className = "input_measure";
        measure.setAttribute("aria-hidden", "true");

        element.append(measure);

        resize_input(input, measure);

        input.addEventListener("input", () => {
            resize_input(input, measure);
        });

    }


    // Confirm or cancel editing.

    let cancelled = false;

    input.addEventListener("keydown", (e) => {

        if (e.key === "Escape") {
            e.preventDefault();
            cancelled = true;
            input.blur();

        } else if (
            e.key === "Enter" &&
            (type !== "textarea" || e.ctrlKey)
        ) {

            e.preventDefault();
            input.blur();

        }

    });


    // Restore the original element and update its content.

input.addEventListener("blur", async () => {

    const value = !cancelled && input.checkValidity()
        ? input.value.trim()
        : current_value;
    let final_value = current_value;

    if (value !== current_value) {
        input.disabled = true;

        try {
            const result = await element_editing(element, value);
            final_value = value;
            synchronize_text_fields(element, value);
            console.log(result.message);

        } catch (error) {
            console.error(error);
            alert("No se pudo guardar el cambio.");
        }

    }
    element.textContent = final_value;
    element.classList.remove("is_editing");
    element.classList.toggle("empty_edit", final_value === "");

}, { once: true });

    input.focus();

}


// Native image picker.

const image_picker = document.createElement("input");

image_picker.type = "file";
image_picker.accept = "image/jpeg,image/png,image/webp";
image_picker.hidden = true;

document.body.append(image_picker);

let selected_image = null;


// Open the image picker.

function edit_image(element) {

    selected_image = element;
    image_picker.value = "";
    image_picker.click();

}


// Image selection and preview.

image_picker.addEventListener("change", () => {

    const file = image_picker.files[0];
    const element = selected_image;

    selected_image = null;

    if (!file || !element) return;
    if (!["image/jpeg", "image/png", "image/webp"].includes(file.type)) {
        alert("Selecciona una imagen JPG, PNG o WebP.");
        return;

    }

    const url = URL.createObjectURL(file);

    const preview = new Image();

    preview.onload = () => {

        const old_url = element.dataset.previewUrl;

        if (element.tagName === "IMG") {

            element.src = url;
            element.dataset.previewUrl = url;

        } else {

            const image = document.createElement("img");

            image.className = element.closest(".cards_space")
                ? "offer_image"
                : "business_image";

            image.alt = element.textContent.trim();
            image.src = url;

            image.dataset.edit = element.dataset.edit;
            image.dataset.editType = "img";
            image.dataset.previewUrl = url;

            image.tabIndex = 0;

            element.replaceWith(image);

        }

        if (old_url) {

            URL.revokeObjectURL(old_url);

        }

        // Future: upload the selected file using FormData.

    };

    preview.onerror = () => {

        URL.revokeObjectURL(url);

        alert("No se pudo abrir la imagen.");

    };

    preview.src = url;

});


// Initialize editable elements.

editable_elements.forEach((element) => {

    element.tabIndex = 0;

    if (text_types.has(element.dataset.editType)) {

        element.classList.toggle(
            "empty_edit",
            element.textContent.trim() === ""
        );

    }

});


// General editing controller.

function activate_editor(e) {

    if (e.target.closest(".inline_edit_input")) return;

    const element = e.target.closest(
        '[data-edit]:not([data-edit-mode="map"])'
    );

    if (!element || element.classList.contains("is_editing")) return;

    const type = element.dataset.editType;

    if (type !== "img" && !text_types.has(type)) return;

    e.preventDefault();

    if (type === "img") {

        edit_image(element);

    } else {

        edit_text(element);

    }

}


// Event delegation.

document.addEventListener("click", activate_editor);

document.addEventListener("keydown", (e) => {

    if (e.key === "Enter" || e.key === " ") {

        activate_editor(e);

    }

});
