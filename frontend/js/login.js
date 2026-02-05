// 1. Função para decodificar os dados do usuário (JWT)
function parseJwt(token) {
    try {
        var base64Url = token.split('.')[1];
        var base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
        var jsonPayload = decodeURIComponent(window.atob(base64).split('').map(function (c) {
            return '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2);
        }).join(''));
        return JSON.parse(jsonPayload);
    } catch (e) {
        console.error("Erro ao decodificar Token:", e);
        return null;
    }
}

// 2. Função que o Google chama após o login
window.handleCredentialResponse = (response) => {
    const data = parseJwt(response.credential);
    if (data) {
        console.log("Usuário logado:", data.name);
        // Salva os dados para usar na home
        localStorage.setItem('usuarioLogado', JSON.stringify({
            nome: data.name,
            foto: data.picture,
            email: data.email
        }));
        // Redireciona
        window.location.href = "home.html";
    }
};

// 3. Função para renderizar o botão com segurança
function inicializarGoogle() {
    const btnDiv = document.getElementById("buttonDiv");

    if (btnDiv && typeof google !== 'undefined') {
        google.accounts.id.initialize({
            // COLA O CÓDIGO LONGO AQUI DENTRO:
            client_id: "1305345947862-abc123def456.apps.googleusercontent.com",
            callback: window.handleCredentialResponse
        });

        google.accounts.id.renderButton(btnDiv, {
            theme: "outline",
            size: "large",
            width: btnDiv.offsetWidth // Ajusta à largura da sua login-box
        });
    } else {
        // Se o elemento ou o script do Google não estiverem prontos, tenta de novo
        setTimeout(inicializarGoogle, 100);
    }
}

// Inicia o processo
inicializarGoogle();