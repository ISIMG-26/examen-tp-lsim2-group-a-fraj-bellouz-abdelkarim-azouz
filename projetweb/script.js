function validateForm() {
    let email = document.getElementById("email").value;
    let pass = document.getElementById("password").value;

    if (email === "" || pass === "") {
        alert("Tous les champs sont obligatoires");
        return false;
    }

    if (pass.length < 4) {
        alert("Mot de passe trop court");
        return false;
    }

    return true;
}