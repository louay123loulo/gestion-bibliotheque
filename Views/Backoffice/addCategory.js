// Validation du formulaire d'ajout de catégorie
document.addEventListener("DOMContentLoaded", function () {
  const form = document.querySelector("form");
  if (!form) return;

  form.addEventListener("submit", function (e) {
    const titre = document.getElementById("title").value.trim();

    // Le titre est obligatoire
    if (titre === "") {
      e.preventDefault();
      alert("Le titre est obligatoire.");
      return;
    }

    // Le titre doit avoir au moins 3 caractères
    if (titre.length < 3) {
      e.preventDefault();
      alert("Le titre doit contenir au moins 3 caractères.");
      return;
    }
  });
});