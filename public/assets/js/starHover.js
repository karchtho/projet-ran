document.addEventListener("DOMContentLoaded", () => {
  const ratings = document.querySelectorAll(".rating-interactive");

  ratings.forEach(rating => {
    const stars = rating.querySelectorAll(".star");

    // Gestion du survol
    stars.forEach((star, index, array) => { // J'aurai appris ici foEach peut renvoier l'élément courant, son index, et la tableau entier.
      star.addEventListener("mouseenter", () => {
        highlightStars(stars, index);
        // console.log(index);
        // console.log(array);

      })
    })

    // Réinitialiser au survol du conteneur rating
    rating.addEventListener('mouseleave', () => {
      resetStars(rating, stars);
    });

  });
})

/**
 * Met en surbrillance les étoiles jusqu'à l'index spécifié (inclus)
 *
 * @param {NodeList} stars - Liste des éléments étoiles
 * @param {number} maxIndex - Index maximum à mettre en surbrillance
 */
function highlightStars(stars, maxIndex) {
  stars.forEach((star, index) => {
    // console.log(index + ' ' + maxIndex);
    if (index <= maxIndex) {
      star.classList.add('hover-highlight');
      star.classList.remove('fa-regular');
      star.classList.add('fa-solid');
    } else {
      star.classList.remove('hover-highlight');
      star.classList.remove('fa-solid');
      star.classList.add('fa-regular');
    }
  });
}
/**
 * Réinitialise l'affichage des étoiles selon la note actuelle enregistrée
 *
 * @param {HTMLElement} rating - L'élément conteneur .rating-interactive
 * @param {NodeList} stars - Liste des éléments étoiles
 */
function resetStars(rating, stars) {
  const currentRating = parseInt(rating.dataset.rating) || 0;
  stars.forEach((star, index) => {
    star.classList.remove('hover-highlight');
    if (index < currentRating) {
      star.classList.remove('fa-regular');
      star.classList.add('fa-solid');
    } else {
      star.classList.remove('fa-solid');
      star.classList.add('fa-regular');
    }
  });
}

