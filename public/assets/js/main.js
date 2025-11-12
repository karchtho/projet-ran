

const body = document.body;
const overlay = document.querySelector('.overlay');

// Messages à afficher dans les modales
const MSG = {
    activiteDelete: 'Cette action supprimera l\'activité et toutes les informatisons associés (séances, prix, coûts, statistiques...). <br> Etes vous sûr(e)s ?',
    adherentDelete: 'Etes-vous sûrs de vouloir supprimer l\'adhérent ? Il/elle sera retiré(e) de tout les séances sur lesquels il/elle est enregistré(e)',
    participantDelete: (nom) => `Êtes-vous sûr de vouloir retirer ${nom || 'cet adhérent'} de cette séance ?`,
    seanceDelete: 'Êtes-vous sûr de vouloir supprimer cette séance ?',
    networkError: 'Une erreur réseau est survenue. Veuillez vérifier votre connexion.',
    parsingError: 'Impossible de traiter la réposne du serveur',
    serverError: 'Erreur serveur, veuillez réessayer',
    validationError: 'Données invalides.',
    sessionExpired: 'Session expirée, Redirection...',
    success: 'Opération réussie !',
    adherentDeleted: 'Adhérent supprimé avec succés.',
    activiteDeleted: 'Activité supprimée avec succées',
    seanceDeleted: 'Séance supprimée avec succées',
    participantDeleted: 'Participant supprimé avec succés',
    genericError: 'Une erreur est survenue',
    doubleConfirm: '<span class="bold">ATTENTION</span> : Cette action est <span class="bold">IRRÉVERSIBLE</span>. Voulez-vous vraiment continuer ?'
};


// Gestion des clics sur les boutons
body.addEventListener('click', (e) => {
    const button = e.target.closest('button');

    // Si pas de bouton, ne rien faire
    if (!button) return;

    // Empêcher la propagation si le bouton est dans un summary
    if (button.closest('summary')) {
        e.stopPropagation();
    }
    
    const form = button.closest('form');

    const { action, type } = button.dataset;
    const actionKey = `${action}-${type}`;

    switch (actionKey) {
        // Actions pour les activités
        case "add-activite":
            overlay.classList.add('show-modale');
            body.classList.add('no-scroll');
            renderActivitesModale();
            break;
        case "edit-activite":
            overlay.classList.add('show-modale');
            body.classList.add('no-scroll');
            renderActivitesModale("Modifier", button.dataset);
            break;
        case "delete-activite":
            showDeleteConfirmation(
                MSG.activiteDelete,
                {
                    action: actionKey,
                    numActivite: button.dataset.numActivite
                }
            );
            break;

        // Actions pour les adhérents
        case "add-adherent":
            overlay.classList.add('show-modale');
            body.classList.add('no-scroll');
            renderAdherentModale();
            break;
        case "edit-adherent":
            overlay.classList.add('show-modale');
            body.classList.add('no-scroll');
            renderAdherentModale("Modifier", button.dataset);
            console.log(button.dataset);

            break;
        case "delete-adherent":
            showDeleteConfirmation(
                MSG.adherentDelete,
                {
                    action: actionKey,
                    numAdherent: button.dataset.numAdherent
                }
            );
            break;


        // Actions pour les séances
        case "add-seance":
            overlay.classList.add('show-modale');
            body.classList.add('no-scroll');
            renderSeanceModale("Ajouter", button.dataset);
            break;

        case "edit-seance":
            // overlay.classList.add('show-modale');
            body.classList.add('no-scroll');
            renderSeanceModale("Modifier", button.dataset);
            break;

        case "delete-seance":
            showDeleteConfirmation(
                MSG.seanceDelete,
                {
                    action: actionKey,
                    numSeance: button.dataset.numSeance,
                    numActivite: button.dataset.numActivite  // contexte additionnel
                }
            );
            break;

        // Actions pour les participants (ajouter ou supprimer un adhérent pour une séance)
        case "add-participant":
            overlay.classList.add('show-modale');
            body.classList.add('no-scroll');
            renderSelectAdherentModale(adherents = [], { numSeance: button.dataset.numSeance });
            // console.log('TODO: Ajouter un participant à la séance', button.dataset.numSeance);
            break;
        case "delete-participant":
            showDeleteConfirmation(
                MSG.participantDelete(button.dataset.participantNom),
                {
                    action: actionKey,
                    numAdherent: button.dataset.numAdherent,
                    numSeance: button.dataset.numSeance  // contexte additionnel
                }
            );
            break;

        //Noter la séance (par participant)
        case "rate-seance":
            overlay.classList.add('show-modale', 'success');
            body.classList.add('no-scroll');
            renderMessageModale(`Note de ${button.dataset.rating}/5 enregistrée !`);

            const endpoint = '/participants/update';
            const ratingData = {
                action: 'rate-seance',
                numAdherent: button.dataset.numAdherent,
                numSeance: button.dataset.numSeance,
                noteAppreciation: button.dataset.rating
            };
            handleRating(endpoint, ratingData);
            break;
        default:
            break;
    }

    //Actions simples
    switch (action) {
        case "cancel":
            resetPendingAction();
            closeModale();
            break;
        case "confirm":
            // Récupérer les données de l'action en attente (stockées en JSON)
            const pendingData = overlay.dataset.pendingAction ? JSON.parse(overlay.dataset.pendingAction) : null;
            console.log(pendingData);

            if (!pendingData) {
                closeModale();
                return;
            }

            // Extraire l'action et son état de confirmation
            const { action, confirmed = false } = pendingData;

            // Définir les actions qui requièrent une double confirmation
            const doubleConfirmActions = ['delete-seance', 'delete-activite', 'delete-adherent'];

            if (doubleConfirmActions.includes(action)) {
                if (confirmed) {
                    // Deuxième confirmation reçue, on supprime vraiment
                    // console.log(`Suppression confirmée 2x: ${action}`);
                    // console.log(pendingData);
                    const endpoint = getDeleteEndpoint(action);
                    handleDelete(endpoint, pendingData)
                    resetPendingAction();
                } else {
                    // Première confirmation, demander la deuxième confirmation
                    overlay.classList.add('show-modale', 'error');
                    renderWarningModale(MSG.doubleConfirm);
                    // Marquer comme confirmé une première fois
                    overlay.dataset.pendingAction = JSON.stringify({ ...pendingData, confirmed: true });
                }
            } else {
                // Actions sans double confirmation (delete-participant, rate-seance, etc.)
                // console.log(`Action confirmée: ${action}`);
                const endpoint = getDeleteEndpoint(action);
                // console.log(pendingData);
                handleDelete(endpoint, pendingData)
                resetPendingAction();
            }
            break;
        case "submit":
            console.log('Soumission du formulaire');
            console.log(button.dataset);
            const endpoint = getFormEndpoint(form);
            if (endpoint) {
                console.log(endpoint);
                handleForm(form, endpoint)
            } else {
                console.error('Impossible de déterminer le type de formulaire');

            }

            break;
        default:
            break;
    }



});

// Fermer la modale en cliquant sur l'overlay
// Utiliser mousedown pour tracker le début du clic
let isMouseDownOnOverlay = false;

overlay.addEventListener('mousedown', (e) => {
    if (e.target === overlay) {
        isMouseDownOnOverlay = true;
    }
});

overlay.addEventListener('mouseup', (e) => {
    // Fermer seulement si le mousedown ET mouseup se font sur l'overlay
    if (isMouseDownOnOverlay && e.target === overlay) {
        closeModale();
    }
    isMouseDownOnOverlay = false;
});

