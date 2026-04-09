const selector = document.getElementById('categoria')
const form = document.getElementById('formulario');

selector.addEventListener('change', function () {
    const valor = this.value;

    if (valor == "1"){
        form.style.marginBottom = '145px';   
    }else{
        form.style.marginBottom = '218px';   
    }
});