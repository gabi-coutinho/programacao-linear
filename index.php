<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programação Linear</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-lg p-5 rounded-4">

        <h1 class="text-center mb-5">
            Sistema de Programação Linear
        </h1>

        <form action="simplex.php" method="POST">

            <div class="row mb-4">

                <div class="col-md-6">
                    <label class="form-label">
                        Quantidade de Variáveis
                    </label>

                    <input
                        type="number"
                        id="numVariaveis"
                        class="form-control"
                        min="2"
                        value="2"
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Quantidade de Restrições
                    </label>

                    <input
                        type="number"
                        id="numRestricoes"
                        class="form-control"
                        min="1"
                        value="2"
                    >
                </div>

            </div>

            <button
                type="button"
                class="btn btn-dark mb-4"
                onclick="gerarCampos()"
            >
                Gerar Campos
            </button>

            <div id="campos"></div>

            <button
                type="submit"
                class="btn btn-primary w-100 mt-4"
            >
                Resolver Problema
            </button>

        </form>

    </div>

</div>

<script>

function gerarCampos() {

    let vars =
        parseInt(document.getElementById('numVariaveis').value);

    let restr =
        parseInt(document.getElementById('numRestricoes').value);

    let html = '';

    // Função objetivo
    html += `
        <h3 class="mb-3">
            Função Objetivo
        </h3>

        <div class="row mb-4">
    `;

    for(let i = 0; i < vars; i++) {

        html += `
            <div class="col">
                <input
                    type="number"
                    step="any"
                    name="obj[]"
                    class="form-control"
                    placeholder="Coeficiente x${i+1}"
                    required
                >
            </div>
        `;
    }

    html += `</div>`;

    // Restrições
    html += `
        <h3 class="mb-3">
            Restrições
        </h3>
    `;

    for(let r = 0; r < restr; r++) {

        html += `
            <div class="card p-3 mb-3 bg-light">
                <div class="row">
        `;

        for(let v = 0; v < vars; v++) {

            html += `
                <div class="col">
                    <input
                        type="number"
                        step="any"
                        name="restricoes[${r}][]"
                        class="form-control"
                        placeholder="x${v+1}"
                        required
                    >
                </div>
            `;
        }

        html += `
            <div class="col-md-2">
                <input
                    type="number"
                    step="any"
                    name="b[]"
                    class="form-control"
                    placeholder="Resultado"
                    required
                >
            </div>
        `;

        html += `
                </div>
            </div>
        `;
    }

    document.getElementById('campos').innerHTML = html;
}

// gerar automático ao abrir
window.onload = gerarCampos;

</script>

</body>
</html>