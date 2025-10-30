

const body = document.body;
const overlay = document.querySelector('.overlay');

body.addEventListener('click', (e) => {
  const button = e.target.closest('button')
  if (!button) return;

  if (button) {
    console.log(button);
    const { action, type } = button.dataset
    if (action === "add" && type === "activite") {
      overlay.classList.add('show-modale');
      renderActivitesModale();
    }
    if (action === "edit" && type === "activite") {
      console.log('hello');
      overlay.classList.add('show-modale');
      renderActivitesModale()
    }
  }
})

/**
 * Génère la modale d'ajout/modification d'un adhérent. Penser à 
 * noter 'Modifier' en premier argument pour changer le bouton.
 * Avoir un objet avec une id pour le bon titre.
 * 
 * @param {string} action 
 * @param {object} data 
 */
function renderAdherentModal(action = 'Ajouter', data = {}) {
  const titre = data.id ? 'Modification d\'un adhérent' : 'Ajout d\'un adhérent';
  const addModale = /* html */ `<div id="modale" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <div class="modale-header">
            <h3 id="modal-title">${titre}</h3>
        </div>
        <form action="" method="post" class="form">
            ${data.id ? `<input type="hidden" name="id" value="${data.id}">` : ''}
            <div class="form-inline">
                <div class="form-stacked">
                    <label for="nom">Nom</label>
                    <input type="text" name="nom" id="nom" value="${data.nom || ''}" required aria-required="true">
                </div>
                <div class="form-stacked">
                    <label for="prenom">Prénom</label>
                    <input type="text" name="prenom" id="prenom" value="${data.prenom || ''}" required aria-required="true">
                </div>
            </div>
            <div class="form-stacked">
                <label for="adresse">Adresse</label>
                <input type="text" name="adresse" id="adresse" value="${data.adresse || ''}" required aria-required="true">
            </div>
            <div class="form-inline">
                <div class="form-stacked">
                    <label for="codePostal">Code postal</label>
                    <input type="text" name="codePostal" id="codePostal" value="${data.codePostal || ''}" pattern="[0-9]{5}" required aria-required="true">
                </div>
                <div class="form-stacked">
                    <label for="dateNaissance">Date de naissance</label>
                    <input type="date" name="dateNaissance" id="dateNaissance" value="${data.dateNaissance || ''}" required aria-required="true">
                </div>
            </div>
            <div class="cta-group">
                <button type="button" class="cta cta-outline-secondary" data-action="cancel">Annuler</button>
                <button type="button" class="cta cta-secondary" data-action="submit">${action}</button>
            </div>
        </form>
    </div>`
  overlay.innerHTML = addModale;
}

/**
 * Génère la modale d'ajout/modification d'une activité. Penser à 
 * noter 'Modifier' en premier argument pour changer le bouton.
 * Avoir un objet avec une id pour le bon titre.
 * 
 * @param {string} action 
 * @param {object} data 
 */
function renderActivitesModale(action = 'Ajouter', data = {}) {
  const titre = data.id ? 'Modification d\'une activité' : 'Ajout d\'une activité';
  const activitesModale = /*html*/ `    <div id="modale" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <div class="modale-header">
            <h3 id="modal-title">${titre}</h3>
        </div>
        <form action="" method="post" class="form">
            ${data.id ? `<input type="hidden" name="id" value="${data.id}">` : ''}
            <div class="form-stacked">
                <label for="nomActivite">Nom de l'activité</label>
                <input type="text" name="nomActivite" id="nomActivite" value="${data.nom || ''}" required aria-required="true">
            </div>
            <div class="form-inline">
                <div class="form-stacked">
                    <label for="coutUnitaire">Coût unitaire (€)</label>
                    <input type="number" name="coutUnitaire" id="coutUnitaire" value="${data.coutUnitaire || ''}" step="0.01" min="0" required aria-required="true">
                </div>
                <div class="form-stacked">
                    <label for="prixUnitaire">Prix unitaire (€)</label>
                    <input type="number" name="prixUnitaire" id="prixUnitaire" value="${data.prixUnitaire || ''}" step="0.01" min="0" required aria-required="true">
                </div>
            </div>
            <div class="cta-group">
                <button type="button" class="cta cta-outline-secondary" data-action="cancel">Annuler</button>
                <button type="button" class="cta cta-secondary" data-action="submit">${action}</button>
            </div>
        </form>
    </div>`
  overlay.innerHTML = activitesModale;
}

function renderSelectModale(seances = [], context = {}) {
  const titre = context.titre || 'Sélectionner une séance';
  const boutonTexte = context.boutonTexte || 'Valider';

  const optionsHTML = seances.map(seance =>
    `<option value="${seance.id}">${seance.activiteNom || seance.nom} - ${seance.date} ${seance.heure ? 'à ' + seance.heure : ''}</option>`
  ).join('');

  const select = /* html */ `    <div id="modale" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <div class="modale-header">
            <h3 id="modal-title">${titre}</h3>
        </div>
        <form action="" method="post" class="form">
            ${context.adherentId ? `<input type="hidden" name="adherentId" value="${context.adherentId}">` : ''}
            ${context.activiteId ? `<input type="hidden" name="activiteId" value="${context.activiteId}">` : ''}
            <div class="form-stacked">
                <label for="dateSeance">Date séance</label>
                <select name="seanceId" id="dateSeance" required aria-required="true">
                    <option value="">-- Choisir une séance --</option>
                    ${optionsHTML}
                </select>
            </div>
            <div class="cta-group">
                <button type="button" class="cta cta-outline-secondary" data-action="cancel">Annuler</button>
                <button type="button" class="cta cta-secondary" data-action="submit">${boutonTexte}</button>
            </div>
        </form>
    </div>`
  overlay.innerHTML = select;
}

function renderMessageModale(message, titre = 'Information') {
  const messageModale = /* html */ `    <div id="modale" role="alertdialog" aria-modal="true" aria-labelledby="modal-title" aria-describedby="modal-message">
        <div class="modale-header">
            <h3 id="modal-title">${titre}</h3>
        </div>
        <form action="" method="post" class="form">
            <p id="modal-message">${message}</p>
            <div class="cta-group">
                <button type="button" class="cta cta-success" data-action="cancel">Compris</button>
            </div>
        </form>
    </div>`
  overlay.innerHTML = messageModale;
}

function renderWarningModale(message, titre = 'Confirmation') {
  const warningModale = /*html */ `    <div id="modale" role="alertdialog" aria-modal="true" aria-labelledby="modal-title" aria-describedby="modal-message">
        <div class="modale-header">
            <h3 id="modal-title">${titre}</h3>
        </div>
        <form action="" method="post" class="form">
            <p id="modal-message">${message}</p>
            <div class="cta-group">
                <button type="button" class="cta cta-danger" data-action="cancel">Non</button>
                <button type="button" class="cta cta-success" data-action="confirm">Oui</button>
            </div>
        </form>
    </div>`
  overlay.innerHTML = warningModale;
}

