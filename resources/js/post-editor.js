import Quill from "quill";
import "quill/dist/quill.snow.css";
import "../css/post-editor.css";

/**
 * Initialize the WYSIWYG editor used by blog posts.
 *
 * Markup:
 *   <div data-quill data-input="content"></div>
 *   <input type="hidden" id="content" name="content" value="...">
 */
function initPostEditor(el) {
    const input = el.dataset.input ? document.getElementById(el.dataset.input) : null;

    const quill = new Quill(el, {
        theme: "snow",
        placeholder: el.dataset.placeholder || "",
        modules: {
            toolbar: [
                [{ header: [2, 3, false] }],
                ["bold", "italic", "underline", "strike"],
                ["blockquote"],
                [{ list: "ordered" }, { list: "bullet" }],
                ["link", "video"],
                ["clean"],
            ],
        },
    });

    if (input && input.value.trim() !== "") {
        quill.clipboard.dangerouslyPasteHTML(input.value);
    }

    const sync = () => {
        if (!input) {
            return;
        }

        const isEmpty = quill.getText().trim() === "";
        input.value = isEmpty ? "" : quill.root.innerHTML;
    };

    quill.on("text-change", sync);

    const form = el.closest("form");
    if (form) {
        form.addEventListener("submit", sync);
    }
}

function initEditors() {
    document.querySelectorAll("[data-quill]").forEach(initPostEditor);
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initEditors);
} else {
    initEditors();
}
