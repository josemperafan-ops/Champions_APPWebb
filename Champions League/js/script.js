function validarFormulario() {
    let inputs = document.querySelectorAll("input, select");
    for (let i = 0; i < inputs.length; i++) {
        if (inputs[i].value === "") {
            alert("Todos los campos son obligatorios");
            return false;
        }
    }
    return true;
}