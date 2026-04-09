fetch('db/getTicketsPorEstado.php')
  .then(response => response.json())
  .then(data => {
    const labels = data.map(item => item.estado);
    const valores = data.map(item => item.total);

    const ctx = document.getElementById('graficoHorizontal').getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [{
          label: 'Quantidade de tickets por estado',
          data: valores,
          backgroundColor: [
            'rgba(75, 192, 192, 0.6)',
            'rgba(255, 159, 64, 0.6)',
            'rgba(153, 102, 255, 0.6)',
            'rgba(255, 99, 132, 0.6)'
          ],
          borderColor: [
            'rgba(75, 192, 192, 1)',
            'rgba(255, 159, 64, 1)',
            'rgba(153, 102, 255, 1)',
            'rgba(255, 99, 132, 1)'
          ],
          borderWidth: 1
        }]
      },
    
      options: {
    indexAxis: 'x', // 👉 transforma em horizontal
    responsive: true,
    maintainAspectRatio: false,
    interaction: {
      mode: 'index',   // <--- MELHOR PARA TOOLTIP
      axis: 'x',
      intersect: false
    },
    plugins: {
      tooltip: {
        enabled: true
      }
    },
    scales: {
      x: {
        beginAtZero: true
      }
    }
  }
    });
  })
  .catch(error => {
    console.error('Erro ao carregar gráfico:', error);
  });

  
  fetch('db/getQuantidadeTicketsPorEstado.php')
    .then(response => response.json())
    .then(data => {
      document.getElementById('info1').textContent = data['Aberto'] ?? 0;
      document.getElementById('info2').textContent = data['Em Processo'] ?? 0;
      document.getElementById('info3').textContent = data['Resolvido'] ?? 0;
      document.getElementById('info4').textContent = data['Fechado'] ?? 0;
    })
    .catch(error => {
      console.error('Erro ao buscar tickets:', error);
      document.getElementById('info1').textContent = 'Erro';
      document.getElementById('info2').textContent = 'Erro';
      document.getElementById('info3').textContent = 'Erro';
      document.getElementById('info4').textContent = 'Erro';
    });
    
