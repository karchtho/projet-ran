function getDeleteEndpoint(action) {
  const [actionType, actionAction] = action.split('-');
  const pluralAction = actionAction + 's';
  return `/${pluralAction}/${actionType}`;
}

async function handleDelete(endpoint, pendingData) {
  let response;
  try {
    console.log(pendingData);

    response = await fetch(endpoint, {
      method: 'DELETE',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(pendingData)
    })

    const result = await response.json();
    console.log(result);

    if (response.ok) {
      switch (endpoint) {
        case '/adherents/delete':
          renderMessageModale(MSG.adherentDeleted);
          overlay.classList.add('success');
          closeModaleDelayed(4000);
          //TODO: redirection, quick fix pour recharger liste à vérifier pour les autres.
          setTimeout(() => {
            window.location.href = '/adherents';
          }, 3500)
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
      console.error('❌ Erreur HTTP:', httpStatus, result);

      if (httpStatus === 500) {
        const errorMessage = result.error || MSG.genericError;

        switch (true) {
          case errorMessage.includes('SQLSTATE[23000]'):
            renderMessageModale('Cette action ne peut pas être effectuée car d\'autres données en dépendent.<br/>Veuillez contacter un technicien pour opérer cette suppression.',
              'Action impossible')
            break;
          case errorMessage.includes('SQLSTATE'):
            // Autres erreurs SQL
            renderMessageModale(
              'Une erreur de base de données est survenue.<br/>Veuillez contacter un technicien.',
              'Erreur serveur'
            );
            break;

          default:
            // Erreur générique 500
            renderMessageModale(errorMessage, 'Erreur serveur');
        }
      } else {
        // Autres codes HTTP d'erreur (4xx, etc.)
        renderMessageModale(result.error || MSG.genericError, 'Erreur');
      }
      overlay.classList.add('danger');
      closeModaleDelayed(8000);
    }

  } catch (error) {
    // Erreur réseau ou parsing JSON
    console.error('❌ Erreur réseau ou parsing JSON :', error);
    if (response) {
      console.error('Status:', response.status);
      console.error('Response text:', response.statusText);
    }

    renderMessageModale(MSG.networkError, 'Erreur réseau');
    overlay.classList.add('danger');
    closeModaleDelayed(5000);
  }


}