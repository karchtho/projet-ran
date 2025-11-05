async function handleRating(endpoint, pendingData) {
  let response;
  try {
    console.log('Rating data:', pendingData);
    response = await fetch(endpoint, {
      method: "POST",
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(pendingData)
    })

    const result = await response.json();
    console.log('Rating result : ', result);
    if (response.ok) {
      renderMessageModale('Note enregistrée avec succès !');
      overlay.classList.add('success');
      closeModaleDelayed(3000);

      // Optionnel: recharger la page pour voir la note mise à jour
      setTimeout(() => {
        location.reload();
      }, 2500);
    } else {
      // Gérer les erreurs
      const httpStatus = response.status;
      console.error('❌ Erreur HTTP:', httpStatus, result);

      if (httpStatus === 500) {
        const errorMessage = result.error || MSG.genericError;

        switch (true) {
          case errorMessage.includes('SQLSTATE'):
            renderMessageModale(
              'Une erreur de base de données est survenue.<br/>Veuillez contacter un technicien.',
              'Erreur serveur'
            );
            break;

          default:
            renderMessageModale(errorMessage, 'Erreur serveur');
        }
      } else {
        // Autres codes HTTP d'erreur (4xx, etc.)
        renderMessageModale(result.error || MSG.genericError, 'Erreur');
      }

      overlay.classList.add('danger');
      closeModaleDelayed(5000);
    }

  } catch (error) {
    console.log(error);
    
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
