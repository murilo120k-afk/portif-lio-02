    const acao = document.createElement("td");

    const editar = document.createElement("a");
    editar.href = `editar.html?id=${encodeURIComponent(livro.id)}`;
    editar.textContent = "Editar";
    editar.setAttribute("aria-label", `Editar ${livro.titulo}`);

    const excluir = document.createElement("button");
    excluir.type = "button";
    excluir.textContent = "Excluir";
    excluir.style.marginLeft = "8px";
    excluir.setAttribute("aria-label", `Excluir ${livro.titulo}`);

    excluir.addEventListener("click", async () => {
      const confirmar = confirm(`Tem certeza que deseja excluir "${livro.titulo}"?`);
      if (!confirmar) return;

      try {
        const resposta = await fetch("../PHP/excluir.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            Accept: "application/json"
          },
          body: JSON.stringify({ id: livro.id })
        });

        const resultado = await resposta.json();

        if (!resposta.ok) {
          throw new Error(resultado.mensagem || "Erro ao excluir livro.");
        }

        await carregarLivros();
        avisar(resultado.mensagem || "Livro excluído com sucesso!");
      } catch (erro) {
        avisar(erro.message, true);
      }
    });

    acao.append(editar, excluir);
    linha.append(acao);
    lista.append(linha);
