// Ajoute les nouvelles publications ici, de la plus récente à la plus ancienne.
// Confirme les détails avec l'agence avant la mise en ligne publique.
const actualites = [
  {
    date: "2026-09-22",
    categorie: "Animation commerciale",
    titre: "Les animatrices de vente de Celebrity House Mali",
    description:
      "Une publication présente l'équipe d'animatrices de vente de l'agence.",
    lien: "https://www.facebook.com/celebrityhousemali"
  },
  {
    date: "2026-08-12",
    categorie: "Sur le terrain",
    titre: "Promotion du thé Idéal Plus à Bamako",
    description:
      "Une publication montre l'équipe en opération de promotion dans les rues de Bamako.",
    lien: "https://www.facebook.com/celebrityhousemali"
  }
];

const liste = document.querySelector("#news-list");
const formatDate = new Intl.DateTimeFormat("fr-FR", {
  day: "numeric",
  month: "long",
  year: "numeric"
});

for (const actualite of actualites) {
  const carte = document.createElement("article");
  carte.className = "news-card";

  const categorie = document.createElement("span");
  categorie.className = "tag";
  categorie.textContent = actualite.categorie;

  const titre = document.createElement("h3");
  titre.textContent = actualite.titre;

  const date = document.createElement("time");
  date.dateTime = actualite.date;
  date.textContent = formatDate.format(
    new Date(`${actualite.date}T12:00:00`)
  );

  const description = document.createElement("p");
  description.textContent = actualite.description;

  const lien = document.createElement("a");
  lien.href = actualite.lien;
  lien.target = "_blank";
  lien.rel = "noopener noreferrer";
  lien.textContent = "Voir la page Facebook";
  lien.setAttribute(
    "aria-label",
    `Voir la page Facebook pour : ${actualite.titre}`
  );

  carte.append(categorie, titre, date, description, lien);
  liste.append(carte);
}