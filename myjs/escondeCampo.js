const select = document.getElementById('categoria');
  const campoExtra = document.getElementById('horas');
  const descricao = document.getElementById('descricao');
  const descricao1 = document.getElementById('espaco');
  const campoExtra1 = document.getElementById('local');
  const campoExtra2 = document.getElementById('data');
  const campoExtra3 = document.getElementById('dataCampo');
  var campoDescricao = document.getElementById('texto');
  var tempo = document.getElementById('horas');

  select.addEventListener('change', function () {
    if (this.value == "1") {
      campoExtra.style.display = 'block'; // mostrar
      descricao.style.display = 'block';
      campoExtra1.style.display = 'block'; // mostrar
      descricao1.style.display = 'block';
      campoExtra2.style.display = 'block';
      campoExtra3.style.display = 'block';
      campoDescricao.innerText = 'Descrição';
      
    } else {
      campoExtra.style.display = 'none';  // ocultar
      descricao.style.display = 'none';
      campoExtra1.style.display = 'none'; // mostrar
      descricao1.style.display = 'none';
      campoExtra2.style.display = 'none'; 
      campoExtra3.style.display = 'none'; 
      campoDescricao.innerText = 'Descrição';
      campoExtra3.value = '2000-02-02';
      tempo.value = 0;

    }
  });

  // Executa uma vez ao carregar a página, para garantir o estado correto
  select.dispatchEvent(new Event('change'))
