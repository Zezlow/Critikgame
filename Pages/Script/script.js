let recherche = document.getElementById("barre_recherche");
let liste = document.getElementById("liste_categories");
let cartes = document.querySelectorAll(".carte_critique");

function filtrer() {
    cartes.forEach(function (carte) {
        let texte = carte.textContent.toLowerCase();
        let categories = carte.querySelector(".categorie_jeu").textContent;

        if (texte.includes(recherche.value.toLowerCase()) && categories.includes(liste.value)) {
            carte.style.display = "";
        } else {
            carte.style.display = "none";
        }
    });
}

// 1. On lit l'adresse de la page 
let adresse = new URLSearchParams(window.location.search);

// 2. On cherche la catégorie et le texte dans cette adresse
let categorieDansAdresse = adresse.get("categorie");
let texteDansAdresse = adresse.get("q");

// 3. S'ils sont dans l'adresse, on les met dans les champs
if (categorieDansAdresse !== null) {
    liste.value = categorieDansAdresse;
}
if (texteDansAdresse !== null) {
    recherche.value = texteDansAdresse;
}

// 4. On filtre une première fois, dès l'ouverture de la page
filtrer();

// 5. On filtre de nouveau à chaque lettre tapée ou changement de catégorie
recherche.addEventListener("input", filtrer);
liste.addEventListener("change", filtrer);