<?php
    $pageTitle = 'Mes réservations';
    $activePage = 'reservations.php';
    require_once '../includes/auth.php';
    require_once '../config/database.php';
    require_once '../includes/header.php';?>

<main>

    <section class="container section">

        <div class="section-head">
            <div>
                <h1 class="page-title">Mes réservations</h1>
                <p class="subtitle">
                    Retrouvez les trajets que vous avez réservés.
                </p>
            </div>

            <a class="btn btn-primary" href="trajets.php">
                Rechercher un trajet
            </a>
        </div>

        <div class="tabs">
            <a class="selected" href="reservations.php">
                Mes réservations
            </a>
        </div>

        <div class="table-panel">
            <table>
                <thead>
                    <tr>
                        <th>Trajet</th>
                        <th>Date et heure</th>
                        <th>Places</th>
                        <th>Total</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td>
                            <strong>Safi → Marrakech</strong>
                            <small>Yassine M.</small>
                        </td>

                        <td>23/12/2026 · 09:00</td>
                        <td>2</td>
                        <td>150 DH</td>

                        <td>
                            <span class="status available">
                                Confirmée
                            </span>
                        </td>

                        <td>
                            <button class="text-button" type="button" data-preview>
                                Annuler
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <strong>Casablanca → Rabat</strong>
                            <small>Salma B.</small>
                        </td>

                        <td>24/12/2026 · 08:30</td>
                        <td>1</td>
                        <td>50 DH</td>

                        <td>
                            <span class="status pending">
                                En attente
                            </span>
                        </td>

                        <td>
                            <button class="text-button" type="button" data-preview>
                                Annuler
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <strong>Agadir → Safi</strong>
                            <small>Amine E.</small>
                        </td>

                        <td>18/12/2026 · 10:00</td>
                        <td>1</td>
                        <td>80 DH</td>

                        <td>
                            <span class="status complete">
                                Terminée
                            </span>
                        </td>

                        <td>
                            <a class="text-link" href="avis.php">
                                Laisser un avis
                            </a>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

    </section>

</main>

<?php require_once '../includes/footer.php'; ?>