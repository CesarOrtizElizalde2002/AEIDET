
document.addEventListener('DOMContentLoaded', function() {
    var botonesDesplegables = document.getElementsByClassName("botonDesplegable");
    for (var i = 0; i < botonesDesplegables.length; i++) {
        botonesDesplegables[i].addEventListener("click", function() {
            this.classList.toggle("active");
            var contenidoDesplegable = this.nextElementSibling;
            if (contenidoDesplegable.style.maxHeight) {
                contenidoDesplegable.style.maxHeight = null;
            } else {
                contenidoDesplegable.style.maxHeight = contenidoDesplegable.scrollHeight + "px";
            } 
        });
    }
});
