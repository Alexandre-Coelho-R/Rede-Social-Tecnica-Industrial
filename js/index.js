document.querySelectorAll(".reacao").forEach(reacao => {
    const comentario = reacao.querySelector(".comentario");
    const box_do_like = reacao.querySelector(".box-do-like");
    const enviar = reacao.querySelector(".enviar");

    comentario.addEventListener("input", () => {
        if (comentario.value === "") {
            box_do_like.classList.remove("oculto");
            enviar.classList.add("oculto");
        } else {
            box_do_like.classList.add("oculto");
            enviar.classList.remove("oculto");
        }

        comentario.style.height = "auto";
        comentario.style.height = comentario.scrollHeight + 2 + "px";
    });
});

document.querySelectorAll(".comentarios").forEach(comentarios => {
    const botao = comentarios.querySelector(".botao");
    const textos = comentarios.querySelector(".textos");
    const cada_comentario = textos.querySelectorAll("p");
    const qtd_comentarios = cada_comentario.length;

    const ehCelular = window.innerWidth <= 600;
    const INICIO = ehCelular ? 3 : 5; 
    const ADICIONAL_CLIQUE = ehCelular ? 3 : 5;

    if (qtd_comentarios > INICIO) {
        botao.textContent = "Mostrar mais comentários"

        let inicio = INICIO;
        for (let i = inicio; i < qtd_comentarios; i++) {
            cada_comentario[i].classList.add("oculto");
        }

        botao.addEventListener("click", () => {
            if (inicio >= qtd_comentarios) {
                inicio = INICIO;
                for (let i = inicio; i < qtd_comentarios; i++) {
                    cada_comentario[i].classList.add("oculto");
                }
                botao.textContent = "Mostrar mais comentários"
            } else {
                for (let i = inicio; i < qtd_comentarios && i < inicio + ADICIONAL_CLIQUE; i++) {
                    cada_comentario[i].classList.remove("oculto");
                }
                inicio += ADICIONAL_CLIQUE;
                if (inicio >= qtd_comentarios) botao.textContent = "Ocultar comentários"
            }
        })
    } else {
        botao.classList.add("oculto");
    }
});
