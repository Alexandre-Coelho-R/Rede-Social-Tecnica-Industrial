document.querySelectorAll(".reacao").forEach(reacao => {
    const comentario = reacao.querySelector(".comentario");
    const like = reacao.querySelector(".like");
    const enviar = reacao.querySelector(".enviar");

    comentario.addEventListener("input", () => {
        if (comentario.value === "") {
            like.classList.remove("oculto");
            enviar.classList.add("oculto");
        } else {
            like.classList.add("oculto");
            enviar.classList.remove("oculto");
        }

        comentario.style.height = "auto";
        comentario.style.height = comentario.scrollHeight + 2 + "px";
    });
});