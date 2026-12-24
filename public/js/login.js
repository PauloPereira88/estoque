const form = document.getElementById('formCadastro');
const identificador = document.getElementById('emailcpf');

function formatarCpf(digitos) {
    return digitos
        .replace(/^(\d{3})(\d)/, '$1.$2')
        .replace(/^(\d{3})\.(\d{3})(\d)/, '$1.$2.$3')
        .replace(/\.(\d{3})(\d)/, '.$1-$2');
}

identificador.addEventListener('input', () => {
    const valor = identificador.value;

    if (/[^0-9.\-\s]/.test(valor)) {
        return;
    }

    const digitos = valor.replace(/\D/g, '').slice(0, 11);
    identificador.value = formatarCpf(digitos);
});

form.addEventListener('submit', () => {
    const valor = identificador.value.trim();

    if (!/[^0-9.\-\s]/.test(valor)) {
        identificador.value = valor.replace(/\D/g, '');
    }
});