function imgPreView(event) {
    const file = event.target.files[0];
    const reader = new FileReader();
    const preview = document.getElementById("preview");
    const previewImage = document.getElementById("previewImage");
    const plus_icon = document.getElementById("plus_icon");
    const upload_text = document.getElementById("upload_text"); 

    if (plus_icon && upload_text != null) {
        preview.removeChild(plus_icon);
        preview.removeChild(upload_text);
    } 

    if (previewImage != null) {
        preview.removeChild(previewImage);
    } 

    reader.onload = function(event) {
        const img = document.createElement("img");
        img.setAttribute("src", reader.result);
        img.setAttribute("id", "previewImage");
        preview.appendChild(img);
    } 

    reader.readAsDataURL(file);
}
