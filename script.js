function validarFormulario() {
 let respuesta = document.getElementById("respuesta").value;
 if (respuesta.trim() === "") {
 alert("Debes ingresar una respuesta antes de continuar.");
 return false;
 }
 return true;
}
