document.addEventListener('DOMContentLoaded', function () {
    const config = {
    type: 'bar', // ou 'line', 'pie', etc.
    data: { 
      // os seus dados aqui
    },
    options: {
      responsive: true,     // Torna o gráfico responsivo
      maintainAspectRatio: false // Permite ajustar a altura manualmente se quiser
    }
  };
  // Primeiro gráfico: Tickets por Tipo
  fetch('db/getTiposTickets.php')
    .then(response => response.json())
    .then(data => {
      const tipos = data.map(item => item.tipo);
      const totais = data.map(item => Number(item.total));

      const ctx = document.getElementById('meuGrafico').getContext('2d');
      new Chart(ctx, {
        type: 'bar',
        data: {
          labels: tipos,
          datasets: [{
            label: 'Tickets por Tipo',
            data: totais,
            backgroundColor: 'rgba(153, 102, 255, 0.5)',
            borderColor: 'rgba(153, 102, 255, 1)',
            borderWidth: 1
          }]
        },
        options: {
          responsive: true,
          plugins: {
            legend: { display: true },
            title: { display: true, text: 'Tickets por Tipo' }
          },
          scales: {
            y: { beginAtZero: true }
          }
        }
      });
    })
    .catch(error => {
      console.error('Erro ao carregar dados do gráfico:', error);
    });

  // Info extra: Utilizador com mais reservas
  fetch('db/getMaisReservas.php')
    .then(response => response.json())
    .then(data => {
      const span = document.getElementById('maisReservas');
      if (data && data.nome && data.total) {
        span.textContent = `${data.nome} (${data.total} reservas)`;
      } else {
        span.textContent = 'Nenhuma reserva encontrada.';
      }
    })
    .catch(error => {
      console.error('Erro ao buscar as reservas:', error);
      document.getElementById('maisReservas').textContent = 'Erro ao carregar dados.';
    });
});

fetch('db/getTotalTickets.php')  
    .then(response => response.json())
    .then(data => {
      const totalTicketsSpan = document.getElementById('totalTickets');
      if (data && typeof data.total === 'number') {
        totalTicketsSpan.textContent = data.total;
      } else {
        totalTicketsSpan.textContent = 'Sem dados';
      }
    })
    .catch(error => {
      console.error('Erro ao carregar total de tickets:', error);
      document.getElementById('totalTickets').textContent = 'Erro ao carregar dados.';
    });

    fetch('db/getMediaHorasAuditorio.php')
      .then(response => response.json())
      .then(data => {
        const mediaHorasSpan = document.getElementById('mediaHoras');
        if (data && typeof data.media === 'number') {
          mediaHorasSpan.textContent = data.media + ' horas';
        } else {
          mediaHorasSpan.textContent = 'Sem dados';
        }
      })
      .catch(error => {
        console.error('Erro ao carregar média de horas:', error);
        document.getElementById('mediaHoras').textContent = 'Erro ao carregar dados.';
      });

      fetch('db/getMediaHorasSalaReunioes.php')
      .then(response => response.json())
      .then(data => {
        const mediaHorasSpan = document.getElementById('mediaHoras1');
        if (data && typeof data.media === 'number') {
          mediaHorasSpan.textContent = data.media + ' horas';
        } else {
          mediaHorasSpan.textContent = 'Sem dados';
        }
      })
      .catch(error => {
        console.error('Erro ao carregar média de horas:', error);
        document.getElementById('mediaHoras1').textContent = 'Erro ao carregar dados.';
      });


