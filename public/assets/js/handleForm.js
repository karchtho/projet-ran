
/**
 * 
 * @param {string} form Formulaire dans le DOM, en l'occurence, button.closest.form
 * @param {string} endpoint Chemin vers les fichiers php de traitement
 */
function handleForm(form, endpoint = null) {
  // console.log("j'ai trouvé mon form");

  const errors = validateForm(form);
  displayErrors(form, errors);
  addRealTimeValidation(form);

  // const payload = buildPayload(form)
  // console.log(payload);

  // const objet = Object.keys(errors);
  // console.log(objet);

  if (Object.keys(errors).length === 0 && endpoint) {
    console.log("try to submit");
    submitForm(endpoint, form)

  }
}

// Focntions de validation 
function isRequiredField(value) {
  return value && value.trim().length > 0;
}

function isValidCodePostal(codePostal) {
  const codePostalRegex = /^\d{5}$/;
  return codePostalRegex.test(codePostal);
}

function isValidDate(dateString) {
  // Convertir YYYY-MM-DD en JJ-MM-AAAA pour validation
  const [year, month, day] = dateString.split('-');
  const formattedDate = `${day}-${month}-${year}`;

  const dateRegex = /^\d{2}-\d{2}-\d{4}$/;
  if (!dateRegex.test(formattedDate)) {
    return false;
  }

  const date = new Date(dateString); // Utiliser le format original pour Date()
  return date instanceof Date && !isNaN(date);
}

function isValidNumber(value) {
  const num = parseFloat(value);
  return !isNaN(num) && num >= 0;
}

function isValidPrice(value) {
  const priceRegex = /^\d{1,3}[.,]\d{1,2}$/
  return priceRegex.test(value)
}

function isValidActivityPrice(coutUnitaire, prixUnitaire) {
  const cout = parseFloat(coutUnitaire);
  const prix = parseFloat(prixUnitaire);

  return !isNaN(cout) && !isNaN(prix) && cout <= prix;
}

function validateForm(form) {
  const errors = {};

  const inputs = form.querySelectorAll('input');

  inputs.forEach(input => {
    const { name, value } = input;

    if (input.type === 'hidden' || name === 'id') {
      return;
    }

    if (!isRequiredField(value)) {
      errors[name] = "Ce champ est obligatoire";
      return;
    }

    if (name === 'codePostal' && !isValidCodePostal(value)) {
      errors[name] = "Le code postal doit contenir 5 chiffres";
    }

    if ((name === 'dateDebut' || name === 'dateNaissance') && !isValidDate(value)) {
      errors[name] = "La date doit être au format JJ-MM-AAAA";
    }

    if ((name === 'coutUnitaire' || name === 'prixUnitaire') && !isValidNumber(value)) {
      errors[name] = "Doit être un nombre positif";
    }

    if ((name === 'coutUnitaire' || name === 'prixUnitaire') && !isValidPrice(value)) {
      errors[name] = "Format de prix invalide";
    }

  });

  const coutInput = form.querySelector('input[name="coutUnitaire"]');
  const prixInput = form.querySelector('input[name="prixUnitaire"]');

  if (coutInput && prixInput && coutInput.value && prixInput.value) {
    if (!isValidActivityPrice(coutInput.value, prixInput.value)) {
      errors['prixUnitaire'] = "Le prix unitaire doit être >= au coût unitaire";
    }
  }
  // console.log(errors);

  return errors;
}

function displayErrors(form, errors = {}) {
  const inputs = form.querySelectorAll('input');

  inputs.forEach(input => {
    const name = input.name;

    if (input.type === 'hidden' || name === 'id') {
      return;
    }

    const oldError = input.parentElement.querySelector('.error-message');
    if (oldError) {
      oldError.remove();
    }
    input.classList.remove('input-error', 'input-valid');

    if (errors[name]) {
      input.classList.add('input-error');

      // TODO: Coisir
      //  Version innerHTML potentiellement dangeureux avec les interactions serveur
      // const errorSpan = /*html*/ `<span class="error-message caption">${errors[name]}</span>`
      // console.log(input.parentElement.innerHTML);
      // input.parentElement.innerHTML+= errorSpan
      // TODO: Ou version appendChild
      const errorSpan = document.createElement('span');
      errorSpan.className = 'error-message caption';
      errorSpan.textContent = errors[name];
      input.parentElement.appendChild(errorSpan);

    } else {
      input.classList.add('input-valid');
    }
  });
}

function addRealTimeValidation(form) {
  const inputs = form.querySelectorAll('input');

  inputs.forEach(input => {
    input.addEventListener('input', () => {
      if (input.type === 'hidden' || input.name === 'id') {
        return;
      }

      const errors = validateForm(form);

      const oldError = input.parentElement.querySelector('.error-message');
      if (oldError) {
        oldError.remove();
      }
      input.classList.remove('input-error', 'input-valid');

      if (errors[input.name]) {
        input.classList.add('input-error');

        const errorSpan = document.createElement('span');
        errorSpan.className = 'error-message caption';
        errorSpan.textContent = errors[input.name];
        input.parentElement.appendChild(errorSpan);
      } else {

        input.classList.add('input-valid');
      }
    })
  });
}

function buildPayload(form) {
  const payload = {};
  const inputs = form.querySelectorAll('input');

  inputs.forEach(input => {
    const { name, value } = input;

    if (name && name != 'submit') {
      payload[name] = value || null;
    }
  });

  return payload;
}

// Fonction pour détecter le type de formulaire et retourner l'endpoint
function getFormEndpoint(form) {
  // Récupérer l'action et le type depuis le formulaire
  const action = form.dataset.action;  // 'add' ou 'edit'
  const type = form.dataset.type;       // 'adherent', 'activite', etc.

  // Endpoints génériques
  const endpoints = {
    'add-adherent': '/adherents/create',
    'edit-adherent': '/adherents/update',
    'add-activite': '/activites/create',
    'edit-activite': '/activites/update',
    'add-seance': '/seances/create',
    'edit-seance': '/seances/update',
    'add-participant': '/participants/create',
    'edit-participant': '/participants/update'
  };

  const key = `${action}-${type}`;
  return endpoints[key] || null;
}

async function submitForm(endpoint = null, form) {
  try {
    // Construction du payload
    const payload = buildPayload(form);
    console.log('Payload intellegient à envoyer :', payload);

    // Fetch du fichier de traitement php 
    const response = await fetch(endpoint, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });

    const result = await response.json();
    const { success, message, error, data } = result;
    const httpStatus = response.status;
    console.log(result);

    console.log(response.ok);

    if (!response.ok) {
      switch (httpStatus) {
        case 400:
          // Erreur de validation
          console.log('❌ Erreur de validation :', error);
          renderMessageModale(error || MSG.validationError, 'Erreur de validation');
          overlay.classList.add('error');
          closeModaleDelayed(5000)
          break;

        case 401:
          // Non authentifié - redirection vers login
          console.log('❌ Non authentifié - redirection');
          renderMessageModale(MSG.sessionExpired, 'Authentification requise');
          overlay.classList.add('danger');
          closeModaleDelayed(4000);
          break;

        case 500:
          // Erreur serveur
          console.error('❌ Erreur serveur :', error);
          renderMessageModale(error || MSG.serverError, 'Erreur serveur');
          overlay.classList.add('danger');
          closeModaleDelayed(5000);
          break;

        default:
          // Autre erreur
          console.error('❌ Erreur HTTP', httpStatus, ':', error);
          renderMessageModale(MSG.genericError, 'Erreur');
          overlay.classList.add('error');
          closeModaleDelayed(5000);
      }
      return;
    }

    if (success) {
      console.log('✅ Succès :', message);
      renderMessageModale(message || MSG.success, 'Succès');
      overlay.classList.add('success');
      closeModaleDelayed(3000);
      // TODO: Rafraîchir les données (fetch pour recharger la liste)

    } else {
      // Cas où success: false mais pas d'erreur HTTP
      console.log('❌ Échec :', error);
      renderMessageModale(error || MSG.genericError, 'Erreur');
      overlay.classList.add('error');
      closeModaleDelayed(5000);
    }
  } catch (error) {
    // Erreur réseau ou parsing JSON
    console.error('❌ Erreur réseau ou parsing JSON :', error);
    renderMessageModale(MSG.networkError, 'Erreur réseau');
    overlay.classList.add('danger');
    closeModaleDelayed(5000);
  }
}

function getDeleteEndpoint(action) {
  const [actionType, actionAction] = action.split('-');
  const pluralAction = actionAction + 's';
  return `/${pluralAction}/${actionType}`;
}

async function handleDelete(endpoint, id) {
  try {

    const response = await fetch(endpoint, {
      method: 'DELETE',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ id })
    })

    const result = await response.json();
    console.log(result);
    httpStatus = response.status;

    if (response.ok) {
      switch (endpoint) {
        case '/adherents/delete':
          renderMessageModale(MSG.adherentDeleted);
          overlay.classList.add('success');
          closeModaleDelayed(4000);
          break;
        case '/activites/delete':
          renderMessageModale(MSG.activiteDeleted);
          overlay.classList.add('success');
          closeModaleDelayed(4000)
          break;
        case '/seances/delete':
          renderMessageModale(MSG.seanceDeleted);
          overlay.classList.add('success');
          closeModaleDelayed(4000);
          break;
        case '/participants/delete':
          renderMessageModale(MSG.participantDeleted);
          overlay.classList.add('success');
          closeModaleDelayed(4000);
          break;
        default:
          break;
      }
    } else {
      // Gérer les erreurs comme dans submitForm
      const httpStatus = response.status;
      renderMessageModale(MSG.genericError, 'Erreur');
      overlay.classList.add('danger');
      closeModaleDelayed(5000);
    }

  } catch (error) {
    // Erreur réseau ou parsing JSON
    console.error('❌ Erreur réseau ou parsing JSON :', error);
    renderMessageModale(MSG.networkError, 'Erreur réseau');
    overlay.classList.add('danger');
    closeModaleDelayed(5000);
  }


}