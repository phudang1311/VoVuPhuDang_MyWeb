const imageInput = document.getElementById("image");
const preview = document.getElementById("preview");
const originalImage = preview.src;
let previewUrl = null;

imageInput.addEventListener("change", function () {
    const file = this.files[0];
    if (previewUrl) {
        URL.revokeObjectURL(previewUrl);
        previewUrl = null;
    }
    if (file) {
        previewUrl = URL.createObjectURL(file);
        preview.src = previewUrl;
    } else {
        preview.src = originalImage;
    }
});