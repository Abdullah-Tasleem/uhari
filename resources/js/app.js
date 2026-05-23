import "./bootstrap";

import Alpine from "alpinejs";
import heroSlider from "./heroSlider";
import imagePreview from "./imagePreview";
import summernoteEditor from "./summernoteEditor";
import categoryModal from './admin/categories';
// import "./admin/categories";
import tagModal from "./admin/tags"; 
import "./admin/blog-status";

window.Alpine = Alpine;

Alpine.data("heroSlider", heroSlider);
Alpine.data("imagePreview", imagePreview);
Alpine.data("summernoteEditor", summernoteEditor);
Alpine.data("tagModal", tagModal);
Alpine.data('categoryModal', categoryModal);
Alpine.start();

document.addEventListener("DOMContentLoaded", () => {
    const el = document.querySelector("#tags");

    if (el) {
        new TomSelect(el, {
            plugins: ["remove_button"],
            placeholder: "Select tags...",
            create: false,
        });
    }
});