<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LabCompare | Home</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/en-tete.css">
    <link rel="stylesheet" href="css/accueil.css">
    <link rel="stylesheet" href="css/pied-de-page.css">
</head>

<body>
    <header>
        <a href="index.php" class="logo">Lab<span>Compare</span></a>
        <nav>
            <a href="index.php" class="actif">Home</a>
            <a href="#laboratoires">Laboratories</a>
            <a href="#">Compare</a>
            <a href="#comment-ca-marche">How it works</a>
            <a href="#" class="lien-labo">For laboratories</a>
        </nav>
        <div class="boutons-header">
            <a href="#" class="bouton-secondaire">Log in</a>
            <a href="#" class="bouton-principal">Sign up</a>
        </div>
    </header>

    <main>
        <section id="accueil">
            <span class="etiquette">Your health, our priority</span>
            <h1>
                Compare the prices of<br>
                <span>medical tests</span><br>
                easily.
            </h1>
            <p>Find laboratories near you, compare confirmed prices and discover their services.</p>
            <a href="#laboratoires" class="bouton-principal grand">Find a laboratory</a>
        </section>

        <section class="atouts">
            <div class="atout">
                <span class="icone">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0F766E" stroke-width="3"
                        stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="4,12 10,18 20,6" />
                    </svg>
                </span>
                <div>
                    <strong>Prices confirmed</strong>
                    <p>Directly by each laboratory</p>
                </div>
            </div>

            <div class="atout">
                <span class="icone">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0F766E" stroke-width="2.5"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" />
                        <polyline points="12,6 12,12 17,15" />
                    </svg>
                </span>
                <div>
                    <strong>Latest update shown</strong>
                    <p>Always know how recent a price is</p>
                </div>
            </div>

            <div class="atout">
                <span class="icone">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0F766E" stroke-width="2.5"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 12 L12 3 L21 12 V21 H3 Z" />
                    </svg>
                </span>
                <div>
                    <strong>Home collection</strong>
                    <p>See who comes to you</p>
                </div>
            </div>
        </section>

        <?php
        // compter les laboratoires
        $nombre = 0;
        foreach ($laboratories as $lab) {
            $nombre = $nombre + 1;
        }
        ?>
        <section id="laboratoires">
            <div class="entete-section">
                <div>
                    <span class="etiquette">Our partners</span>
                    <h2>Available laboratories</h2>
                </div>
                <p><?= $nombre ?> <?= $nombre == 1 ? 'laboratory' : 'laboratories' ?> found</p>
            </div>

            <div class="rangee">
                <?php foreach ($laboratories as $lab): ?>
                <?php
                // premier prix de la liste du laboratoire
                $offre = null;
                foreach ($lab['prix'] as $ligne_prix) {
                    if ($offre == null) {
                        $offre = $ligne_prix;
                    }
                }

                // photo du laboratoire : existe-t-elle dans le dossier images ?
                $photo_existe = file_exists(__DIR__ . '/images/' . $lab['image']);

                ?>
                <article class="carte carte-labo">

                    <?php if ($photo_existe): ?>
                    <img src="images/<?= htmlspecialchars($lab['image']) ?>" alt="<?= htmlspecialchars($lab['nom']) ?>"
                        class="photo-labo">
                    <?php else: ?>
                    <div class="photo-labo sans-photo">Lab photo</div>
                    <?php endif; ?>

                    <div class="infos-labo">
                        <span class="localisation">
                            <?= htmlspecialchars($lab['ville']) ?> · <?= htmlspecialchars($lab['quartier']) ?>
                        </span>
                        <h3><?= htmlspecialchars($lab['nom']) ?></h3>
                        <p class="adresse"><?= htmlspecialchars($lab['adresse']) ?></p>

                        <?php if ($lab['prelevement_domicile']): ?>
                        <span class="badge badge-oui">Home collection</span>
                        <?php else: ?>
                        <span class="badge badge-non">Lab collection only</span>
                        <?php endif; ?>

                        <?php if ($offre): ?>
                        <div class="boite-prix">
                            <span class="nom-analyse"><?= htmlspecialchars(get_analysis_name($offre['analyse_id'], $analyses)) ?></span>
                            <div class="ligne-prix">
                                <strong><?= number_format($offre['prix'], 2, '.', '') . ' MAD' ?></strong>
                                <small>Updated <?= htmlspecialchars($offre['date_maj']) ?></small>
                            </div>
                        </div>
                        <?php endif; ?>

                        <a href="details.html" class="details-btn">View details</a>
                    </div>
                </article>
                <?php endforeach; ?>

          
            </div>
        </section>

        <section id="comment-ca-marche">
            <span class="etiquette">Simple and fast</span>
            <h2>How does it work?</h2>
            <div class="rangee">
                <div class="etape">
                    <span class="numero">1</span>
                    <h3>Search</h3>
                    <p>Choose a test and your neighborhood.</p>
                </div>
                <div class="etape">
                    <span class="numero">2</span>
                    <h3>Compare</h3>
                    <p>See confirmed prices side by side.</p>
                </div>
                <div class="etape">
                    <span class="numero">3</span>
                    <h3>Book</h3>
                    <p>Send an appointment request.</p>
                </div>
            </div>
        </section>

        <section class="appel-labo">
            <div class="bandeau">
                <div>
                    <h2>You run a laboratory?</h2>
                    <p>Create your account, manage your prices and receive appointment requests.</p>
                </div>
                <a href="#" class="bouton-blanc grand">Create account</a>
            </div>
        </section>
    </main>

    <footer>
        <h2>LabCompare</h2>
        <p>Find and compare medical laboratories in Tanger.</p>
        <p class="liens-footer">Home &nbsp;·&nbsp; Laboratories &nbsp;·&nbsp; How it works &nbsp;·&nbsp; Log in</p>
        <small>&copy; 2026 LabCompare. All rights reserved.</small>
    </footer>
</body>

</html>