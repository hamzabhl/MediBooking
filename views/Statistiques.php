<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Statistiques - MediBooking</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="container py-4">
    <h2 class="mb-4">Vos statistiques sur les 7 derniers jours</h2>

    <table class="table table-bordered text-center">
        <thead class="table-light">
            <tr>
                <th>Jour</th>
                <th>Total</th>
                <th>Confirmés</th>
                <th>Annulés</th>
            </tr>
        </thead>
        <tbody id="statsTableBody">
            <tr><td colspan="4">Chargement...</td></tr>
        </tbody>
    </table>

    <canvas id="statsChart" height="100"></canvas>

    <script>
        fetch('../controller/statsController.php')
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    document.getElementById('statsTableBody').innerHTML =
                        `<tr><td colspan="4" class="text-danger">Erreur : ${data.error}</td></tr>`;
                    return;
                }

                const tableBody = document.getElementById('statsTableBody');
                tableBody.innerHTML = '';
                const labels = [];
                const confirmes = [];
                const annules = [];

                data.forEach(row => {
                    labels.push(row.jour);
                    confirmes.push(row.confirmes);
                    annules.push(row.annules);
                    tableBody.innerHTML += `
                        <tr>
                            <td>${row.jour}</td>
                            <td>${row.total}</td>
                            <td class="text-success">${row.confirmes}</td>
                            <td class="text-danger">${row.annules}</td>
                        </tr>
                    `;
                });

                new Chart(document.getElementById('statsChart').getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: labels.reverse(),
                        datasets: [
                            {
                                label: 'Confirmés',
                                data: confirmes.reverse(),
                                backgroundColor: 'rgba(40, 167, 69, 0.7)'
                            },
                            {
                                label: 'Annulés',
                                data: annules.reverse(),
                                backgroundColor: 'rgba(220, 53, 69, 0.7)'
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: { beginAtZero: true }
                        }
                    }
                });
            })
            .catch(error => {
                document.getElementById('statsTableBody').innerHTML =
                    `<tr><td colspan="4" class="text-danger">Erreur de chargement</td></tr>`;
                console.error(error);
            });
    </script>
</body>
</html>