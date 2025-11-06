let closeModaleTimeout = null;

/**
 * Ferme la modale et réinitialise l'overlay
 */
function closeModale() {
    if (closeModaleTimeout) {
        clearTimeout(closeModaleTimeout);
        closeModaleTimeout = null;
    }

    overlay.classList.remove('show-modale', 'error', 'success', 'danger');
    body.classList.remove('no-scroll');
    overlay.innerHTML = '';
    location.reload();
}

/**
 * Ferme la modale après un délai (avec gestion du timeout)
 * @param {number} delay - Délai en millisecondes
 */
function closeModaleDelayed(delay = 3000) {
    // Annuler tout timeout précédent
    if (closeModaleTimeout) {
        clearTimeout(closeModaleTimeout);
    }

    // Créer un nouveau timeout
    closeModaleTimeout = setTimeout(() => {
        closeModale();
        closeModaleTimeout = null;
        // TODO: penser à vérifier si je veux garder le reload ou non... 
        location.reload();
    }, delay);
}


/**
 * Génère la modale d'ajout/modification d'un adhérent. Penser à
 * noter 'Modifier' en premier argument pour changer le bouton.
 * Avoir un objet avec une id pour le bon titre.
 *
 * @param {string} action
 * @param {object} data
 */
function renderAdherentModale(action = 'Ajouter', data = {}) {
    const titre = data.numAdherent ? 'Modification d\'un adhérent' : 'Ajout d\'un adhérent';
    const aherentModale = /* html */ `<div id="modale" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <div class="modale-header">
            <h3 id="modal-title">${titre}</h3>
        </div>
        <form action="" method="post" class="form" data-action="${data.numAdherent ? 'edit' : 'add'}" data-type="adherent">
            ${data.numAdherent ? `<input type="hidden" name="numAdherent" value="${data.numAdherent}">` : ''}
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
            <div class="form-stacked">
                <label for="ville">Ville</label>
                <input type="text" name="ville" id="ville" value="${data.ville || ''}" required aria-required="true">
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
    overlay.innerHTML = aherentModale;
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
    const titre = data.numActivite ? 'Modification d\'une activité' : 'Ajout d\'une activité';
    const activitesModale = /*html*/ `    <div id="modale" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <div class="modale-header">
            <h3 id="modal-title">${titre}</h3>
        </div>
        <form action="" method="post" class="form" data-action="${data.numActivite ? 'edit' : 'add'}" data-type="activite">
            ${data.numActivite ? `<input type="hidden" name="numActivite" value="${data.numActivite}">` : ''}
            <div class="form-stacked">
                <label for="nomActivite">Nom de l'activité</label>
                <input type="text" name="nomActivite" id="nomActivite" value="${data.nomActivite || ''}" required aria-required="true">
            </div>
            <div class="form-stacked">
                <label for="photo">Photo (URL)</label>
                <input type="url" id="photo" name="photo" value="${data.photo || ''}" placeholder="https://...">
            </div>

            <div class="form-stacked">
                <label for="icone">Icone Font Awesome</label>
                <input type="text" id="icone" name="icone" value="${data.icone || ''}" placeholder="fa-solid fa-mountain-sun">
            </div>
            <div class="form-inline">
                <div class="form-stacked">
                    <label for="coutUnitaire">Coût unitaire (€)</label>
                    <input type="number" name="coutUnitaire" id="coutUnitaire" value="${data.coutUnitaire || ''}" step="0.05" min="0" required aria-required="true">
                </div>
                <div class="form-stacked">
                    <label for="prixUnitaire">Prix unitaire (€)</label>
                    <input type="number" name="prixUnitaire" id="prixUnitaire" value="${data.prixUnitaire || ''}" step="0.05" min="0" required aria-required="true">
                </div>
            </div>
            <div class="cta-group">
                <button type="button" class="cta cta-outline-secondary" data-action="cancel">Annuler</button>
                <button type="button" class="cta cta-secondary" data-action="submit">${action}</button>
            </div>
        </form>
    </div>`
    overlay.innerHTML = activitesModale;
    console.log(data);

}

/**
 * Génère la modale pour ajouter/modifier une séance.
 *
 * @param {string} action - 'Ajouter' ou 'Modifier'
 * @param {object} data - Données de la séance (seanceId, activiteId, dateDebut, heureDebut)
 */
function renderSeanceModale(action = 'Ajouter', data = {}) {
    const titre = data.numSeance ? 'Modification d\'une séance' : 'Ajout d\'une séance';
    const seanceModale = /* html */ `
    <div id="modale" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <div class="modale-header">
            <h3 id="modal-title">${titre}</h3>
        </div>
        <form action="" method="post" class="form" data-action="${data.numSeance ? 'edit' : 'add'}" data-type='seance'>
            ${data.numSeance ? `<input type="hidden" name="numSeance" value="${data.numSeance}">` : ''}
            ${data.numActivite ? `<input type="hidden" name="numActivite" value="${data.numActivite}">` : ''}
            <div class="form-inline">
                <div class="form-stacked">
                    <label for="dateDebut">Date de la séance</label>
                    <input type="date" name="dateDebut" id="dateDebut" value="${data.dateDebut || ''}" required aria-required="true">
                </div>
                <div class="form-stacked">
                    <label for="heureDebut">Heure de début</label>
                    <input type="time" name="heureDebut" id="heureDebut" value="${data.heureDebut || ''}" required aria-required="true">
                </div>
            </div>
            <div class="cta-group">
                <button type="button" class="cta cta-outline-secondary" data-action="cancel">Annuler</button>
                <button type="button" class="cta cta-secondary" data-action="submit">${action}</button>
            </div>
        </form>
    </div>`
    overlay.innerHTML = seanceModale;
}

/**
 * Génère la modale pour ajouter un adhérent à une séance existante.
 * Permet de sélectionner un adhérent parmi une liste.
 *
 * @param {array} adherents - Liste des adhérents disponibles
 * @param {object} context - Contexte avec seanceId
 */
async function renderSelectAdherentModale(adherents = [], context = {}) {
    const titre = 'Ajouter un adhérent à la séance';
    adherents = await getAdherentsList('/adherents/list') 
    const optionsHTML = adherents.map(adherent =>
        `<option value="${adherent.numAdherent}">${adherent.nom.toUpperCase()} ${adherent.prenom}</option>`
    ).join('');

    const selectModale = /* html */ `<div id="modale" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <div class="modale-header">
            <h3 id="modal-title">${titre}</h3>
        </div>
        <form action="" method="post" class="form" data-action="add" data-type='participant'>
            ${context.numSeance ? `<input type="hidden" name="numSeance" value="${context.numSeance}">` : ''}
            <div class="form-stacked">
                <label for="numAdherent">Sélectionner un adhérent</label>
                <select name="numAdherent" id="numAdherent" required aria-required="true">
                    <option value="">-- Choisir un adhérent --</option>
                    ${optionsHTML}
                </select>
            </div>
            <div class="cta-group">
                <button type="button" class="cta cta-outline-secondary" data-action="cancel">Annuler</button>
                <button type="button" class="cta cta-secondary" data-action="submit">Ajouter</button>
            </div>
        </form>
    </div>`
    overlay.innerHTML = selectModale;
}

/**
 * Génère la modale contenant un message de succès ou d'erreur.
 *
 * @param {string} message
 * @param {string} titre
 */
function renderMessageModale(message, titre = 'Information') {
    const messageModale = /* html */ `    
    <div id="modale" role="alertdialog" aria-modal="true" aria-labelledby="modal-title" aria-describedby="modal-message">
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

/**
 * Génère la modale contenant un message d'alerte avec confirmation.
 *
 * @param {string} message
 * @param {string} titre
 */
function renderWarningModale(message, titre = 'Confirmation') {
    const warningModale = /*html */ `    
    <div id="modale" role="alertdialog" aria-modal="true" aria-labelledby="modal-title" aria-describedby="modal-message">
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

function setPendingAction(data = {}) {
    const { action, id, type } = data;
    overlay.dataset.pendingAction = action;
    overlay.dataset.pendingSeanceId = id;
    overlay.dataset.pendingActiviteId = type;
}

function resetPendingAction() {
    overlay.dataset.pendingAction = '';
    overlay.dataset.pendingSeanceId = '';
    overlay.dataset.pendingActiviteId = '';
}

function showDeleteConfirmation(message, pendingActionData = null) {
    console.log('pendingActionData:', pendingActionData); // Pour déboguer

    overlay.classList.add('show-modale', 'error');
    body.classList.add('no-scroll');

    if (pendingActionData) {
        // Stocker les données en JSON pour pouvoir les parser plus tard
        const pendingActionJSON = JSON.stringify(pendingActionData);
        console.log('pendingActionJSON:', pendingActionJSON); // Pour déboguer
        overlay.dataset.pendingAction = pendingActionJSON;
    }

    renderWarningModale(message);
}