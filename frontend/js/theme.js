const btn = document.getElementById('toggleTheme');
const body = document.body;

// 1. Ao carregar a página, verifica se já existe uma preferência salva
const temaSalvo = localStorage.getItem('tema');

if (temaSalvo === 'dark') {
    body.classList.add('dark-mode');
}

// 2. Evento de clique para alternar e salvar a preferência
btn.addEventListener('click', () => {
    body.classList.toggle('dark-mode');

    // 3. Verifica se a classe está ativa e salva no localStorage
    if (body.classList.contains('dark-mode')) {
        localStorage.setItem('tema', 'dark');
    } else {
        localStorage.setItem('tema', 'light');
    }
});