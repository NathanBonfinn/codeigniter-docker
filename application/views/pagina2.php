<!DOCTYPE html>
<html>
<head>
    <title>Página 2</title>
</head>
<body>

    <h1>Página 2</h1>

    <p>Esta é a segunda página do desafio.</p>

    <button id="botao">Clique aqui</button>

    <br><br>

    <a href="/index.php/welcome/pagina1">
        Voltar para a Página 1
    </a>

    <script>
        const botao = document.getElementById("botao");

        botao.addEventListener("click", function() {
            botao.style.backgroundColor = "green";
            botao.style.color = "white";
            botao.innerHTML = "Você clicou!";
        });
    </script>

</body>
</html>