
<?php

// Include configuration and functions files
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

// Get workshop data
$workshops = getWorkshops();

?>

<!DOCTYPE html>
<html lang="ms">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= APP_NAME ?></title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

</head>

<body>

    <main class="container py-4">

        <!-- Page Title -->
        <h1 class="h3 mb-4">
            <?= APP_NAME ?> (Versi <?= APP_VERSION ?>)
        </h1>

        <!-- Workshop Table -->
        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">

                    <tr>
                        <th>Kod</th>
                        <th>Nama Bengkel</th>
                        <th>Jam</th>
                        <th>Yuran</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($workshops as $w): ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars($w['code']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($w['title']) ?>
                        </td>

                        <td>
                            <?= $w['hours'] ?>
                        </td>

                        <td>
                            <?= formatRinggit($w['fee']) ?>
                        </td>

                    </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <!-- Total Workshop Fees -->
        <div class="alert alert-success">

            <h4 class="mb-0">
                Total Workshop Fees:
                <?= formatRinggit(totalFee($workshops)) ?>
            </h4>

        </div>

    </main>

</body>

</html>
