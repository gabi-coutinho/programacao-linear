<?php
function simplex($A, $b, $c)
{
    $m = count($A);
    $n = count($c);

     $tableau = [];

    for ($i = 0; $i < $m; $i++) {
        $row = $A[$i];

        for ($j = 0; $j < $m; $j++) {
            $row[] = ($i == $j) ? 1 : 0;
        }

        $row[] = $b[$i];

        $tableau[] = $row;
    }

    $objective = [];

    foreach ($c as $coef) {
        $objective[] = -$coef;
    }

    for ($i = 0; $i < $m; $i++) {
        $objective[] = 0;
    }

    $objective[] = 0;

    $tableau[] = $objective;

    while (true) {

        $lastRow = $tableau[$m];

        $pivotCol = array_search(min($lastRow), $lastRow);

        if ($lastRow[$pivotCol] >= 0) {
            break;
        }

         $ratios = [];

        for ($i = 0; $i < $m; $i++) {
            if ($tableau[$i][$pivotCol] > 0) {
                $ratios[$i] = $tableau[$i][count($tableau[$i]) - 1] / $tableau[$i][$pivotCol];
            }
        }

        $pivotRow = array_keys($ratios, min($ratios))[0];

        $pivot = $tableau[$pivotRow][$pivotCol];

        for ($j = 0; $j < count($tableau[$pivotRow]); $j++) {
            $tableau[$pivotRow][$j] /= $pivot;
        }

        for ($i = 0; $i < count($tableau); $i++) {

            if ($i != $pivotRow) {

                $factor = $tableau[$i][$pivotCol];

                for ($j = 0; $j < count($tableau[$i]); $j++) {
                    $tableau[$i][$j] -= $factor * $tableau[$pivotRow][$j];
                }
            }
        }
    }

    return $tableau;

}

$obj = $_POST['obj'];
$A = $_POST['restricoes'];
$b = $_POST['b'];

$result = simplex($A, $b, $obj);

$z = round($result[count($result)-1][count($result[0])-1], 2);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-lg rounded-4 p-4">

        <h1 class="text-center mb-4">
            Resultado do Método Simplex
        </h1>

        <div class="alert alert-success text-center fs-4">
            Valor ótimo de Z = <?= $z ?>
        </div>

        <table class="table table-bordered table-striped text-center">

            <?php foreach ($result as $row): ?>
                <tr>
                    <?php foreach ($row as $value): ?>
                        <td><?= round($value, 2) ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>

        </table>

        <div class="mt-5">
            <h3 class="text-center mb-4">Gráfico da Função Objetivo</h3>
            <canvas id="grafico"></canvas>
        </div>

        <a href="index.php" class="btn btn-dark mt-4">
            Novo Cálculo
        </a>

    </div>

</div>

<script>

const ctx = document.getElementById('grafico');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Resultado'],
        datasets: [{
            label: 'Valor ótimo de Z',
            data: [<?= $z ?>]
        }]
    }
});

</script>

</body>
</html>