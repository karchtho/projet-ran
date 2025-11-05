document.addEventListener('DOMContentLoaded', () => {
  const filterSelect = document.querySelector('#search');
  const adherentCards = document.querySelectorAll('.adherent-card');
  
  if (!filterSelect) {
    return;
  }

  filterSelect.addEventListener('change', (e) => {
    const selectedId = e.target.value;
    adherentCards.forEach(card => {
      const cardId = card.dataset.numAdherent;
      const matches = !selectedId || cardId === selectedId;

      if (matches) {
        card.parentElement.classList.remove('hide')
      } else {
        card.parentElement.classList.add('hide')
      }
    });
  });
});
