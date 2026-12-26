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

if (window.innerWidth > 600) {
    document.querySelectorAll(".comentarios").forEach(comentarios => {
        const botao = comentarios.querySelector(".botao");
        const textos = comentarios.querySelector(".textos");
        const cada_comentario = textos.querySelectorAll("p");
        const qtd_comentarios = cada_comentario.length;

        if (qtd_comentarios > 5) {
            const adicional_clique = 3;

            botao.textContent = "Mostrar mais comentários"

            let inicio = 5;
            for (let i = inicio; i < qtd_comentarios; i++) {
                cada_comentario[i].classList.add("oculto");
            }

            botao.addEventListener("click", () => {
                if (inicio >= qtd_comentarios) {
                    inicio = 5;
                    for (let i = inicio; i < qtd_comentarios; i++) {
                        cada_comentario[i].classList.add("oculto");
                    }
                    botao.textContent = "Mostrar mais comentários"
                } else {
                    for (let i = inicio; i < qtd_comentarios && i < inicio + adicional_clique; i++) {
                        cada_comentario[i].classList.remove("oculto");
                    }
                    inicio += adicional_clique;
                    if (inicio >= qtd_comentarios) botao.textContent = "Ocultar comentários"
                }
            })
        } else {
            botao.classList.add("oculto");
        }
    });
} else {
    document.querySelectorAll(".comentarios").forEach(comentarios => {
        const textos = comentarios.querySelector(".textos");
        const botao = comentarios.querySelector(".botao");

        textos.classList.add("oculto");
        let oculto = true;

        botao.addEventListener("click", () => {
            botao.textContent = oculto ? "Ocultar comentários" : "Mostrar comentários";
            textos.classList.toggle("oculto");
            oculto = !oculto
        })
    });
}