// Stocker les instances des graphiques
let chartInstances = {};

function capitalize(str) {
  if (!str) return '';
  return str.charAt(0).toUpperCase() + str.slice(1).toLowerCase();
}

function renderDashboard() {
  const { recentRatings,
    recentActiviteByAdherents,
    activitesByDay,
    participationsByAge} = dashboardData;

  // Détruire les anciens graphiques avant d'en créer de nouveaux
  Object.values(chartInstances).forEach(chart => {
    if (chart) chart.destroy();
  });
  chartInstances = {};

  // Notes des séances des 30 derniers jours
  const notes = recentRatings.map(e => e.noteAppreciation)
  const nombreNotes = recentRatings.map(e => e.nombre);
  const ctxRecentRatings = document.getElementById('chartRecentRating');
  chartInstances.recentRatings = new Chart(ctxRecentRatings, {
      type: 'bar',
      data: {
        labels: notes,
        datasets: [{
          label: 'Nombre de notes',
          data: nombreNotes,
          borderWidth: 1,
          backgroundColor: '#2C3E50',
          borderRadius: 10
        }]
      },
      options: {
              responsive: true,
        aspectRatio: 1.4,
        indexAxis: 'y',
        scales: {
          x: {
            beginAtZero: true
          }
        }
      }
    });


  // Adhérents par activités 30 derniers jours.
  const ctxadherentsByRecentSeanceAndActivite = document.getElementById('chartRecentActiviteByAdherents');

  const nomActivite = recentActiviteByAdherents.map(e => capitalize(e.nomActivite))
  const participations = recentActiviteByAdherents.map(e => e.nbAdherents)
  chartInstances.activitesByAdherents = new Chart(ctxadherentsByRecentSeanceAndActivite, {
      type: 'bar',
      data: {
        labels: nomActivite,
        datasets: [{
          label: 'Participations',
          data: participations,
          borderWidth: 1,
          backgroundColor: '#2C3E50',
          borderRadius: 10
        }]
      },
      options: {
        responsive: true,
        aspectRatio: 1.4,
        indexAxis: 'x',
        scales: {
          x: {
            beginAtZero: true
          }
        }
      }
    });

  // Nombre d'activitées par jour de la semaine
  const ctxNumberAcivitesByDay = document.getElementById('chartNumberActivitesbyDay');
  const jour = activitesByDay.map(e => capitalize(e.dayOfWeek))
  const nbActivites = activitesByDay.map(e => e.nbActiviteByDay)
  chartInstances.activitesByDay = new Chart(ctxNumberAcivitesByDay, {
      type: 'line',
      data: {
        labels: jour,
        datasets: [{
          label: 'Nombre d\'activité',
          data: nbActivites,
          borderWidth: 1,
          backgroundColor: '#2C3E50',
          borderColor: '#2C3E50',
          tension: 0.15
        }]
      },
      options: {
        responsive: true,
        aspectRatio: 0.9,
        indexAxis: 'x',
        scales: {
          x: {
            beginAtZero: true
          },
          y: {
            beginAtZero: true
          }
        }
      }
    });


  const ctxchartParticipationsByAge = document.getElementById('chartParticipationsByAge')
  const ageGroups = participationsByAge.map(e => e.ageGroup)
  const nbAdherents = participationsByAge.map(e => e.nbAdherents)
  chartInstances.participationsByAge = new Chart(ctxchartParticipationsByAge, {
      type: 'doughnut',
      data: {
        labels: ageGroups,
        datasets: [{
          label: 'Nombre d\'adherents',
          data: nbAdherents,
          borderWidth: 3,
          backgroundColor: ['#2B3D4F', '#E84800', '#E8AF00', '#A8672A', '#919AA4'],
          borderRadius: 10
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              padding: 15,
              font: {
                size: 12
              }
            }
          },
          datalabels: {
            color: '#fff',
            font: {
              size: 14,
              weight: 'bold'
            },
            backgroundColor: null,
            borderWidth: 0
          }
        }
      }
    });
}

// Initialiser au chargement
document.addEventListener('DOMContentLoaded', renderDashboard);

// Fonction debounce pour éviter trop d'appels
function debounce(func, wait) {
  let timeout;
  return function executedFunction(...args) {
    const later = () => {
      clearTimeout(timeout);
      func(...args);
    };
    clearTimeout(timeout);
    timeout = setTimeout(later, wait);
  };
}

// Recréer les graphiques lors du redimensionnement (avec debounce de 250ms)
window.addEventListener('resize', debounce(renderDashboard, 250));




