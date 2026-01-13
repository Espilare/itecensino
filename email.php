
<script>

document.addEventListener("DOMContentLoaded", function() {
    const formButton = document.querySelector("#submitContactForm");

    formButton.addEventListener("click", function() {
        const nome = document.querySelector(".input-halfrght input").value.trim();
        const email = document.querySelector(".input-halflft input").value.trim();
        const mensagem = document.querySelector(".form-comment").value.trim();

        if (!nome || !email || !mensagem) {
            alert("Por favor, preencha todos os campos!");
            return;
        } 

        const xhr = new XMLHttpRequest();
        xhr.open("POST", "include/enviar-contato.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

        xhr.onload = function() {
            if (xhr.status === 200) {
				console.log(xhr.responseText);
                try {
                    const response = JSON.parse(xhr.responseText);
                    if (response.status) {
                        alert("Mensagem enviada com sucesso!");
                    } else {
                    }
                } catch (error) {
                    alert("Erro ao enviar a mensagem. Tente novamente.");
                }
            } else {
                alert("Erro ao conectar com o servidor.");
            }
        };

		var params = "&nome="+nome+"&email="+email+"&mensagem="+mensagem;
		
        xhr.send(params);
    });
});

</script>

<?php //$_SERVER["REQUEST_METHOD"] = 'POST' ?>
<?php //include 'include/enviar-contato.php' ?>