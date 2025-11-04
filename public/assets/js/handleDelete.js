function getDeleteEndpoint(action) {
  const [actionType, actionAction] = action.split('-');
  const pluralAction = actionAction + 's';
  return `/${pluralAction}/${actionType}`;
}

async function handleDelete(endpoint, pendingData) {
  try {
    console.log(pendingData);
    
    const response = await fetch(endpoint, {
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
          },3500)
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