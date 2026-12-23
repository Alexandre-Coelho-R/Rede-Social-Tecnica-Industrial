document.querySelectorAll(".reacao").forEach(reacao => {
    const comentario = reacao.querySelector(".comentario");
    const like = reacao.querySelector(".like");
    const enviar = reacao.querySelector(".enviar");
    const box_do_like = reacao.querySelector(".box-do-like");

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