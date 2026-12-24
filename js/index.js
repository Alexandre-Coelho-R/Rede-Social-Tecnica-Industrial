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