<?php
require_once "/site/config/database.php";

$sql = "
    SELECT
        f.id,
        f.nom,
        f.slug,
        f.description,
        f.image,
        i.nom AS institution_nom,
        i.sigle AS institution_sigle
    FROM facultes f
    INNER JOIN institutions i
        ON f.institution_id = i.id
    ORDER BY i.nom ASC, f.nom ASC
";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$facultes = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Facultés | ISTM & ISP Méthodiste de Mulongo</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        institution: "#0B2A5B",
                        gold: "#EAB308"
                    }
                }
            }
        }
    </script>

</head>

<body class="bg-gray-50 text-gray-800">


<!-- ========================================================= -->
<!-- HEADER -->
<!-- ========================================================= -->

<header class="bg-institution text-white sticky top-0 z-50 shadow-lg">

    <div class="max-w-7xl mx-auto px-6">

        <div class="flex items-center justify-between h-20">

            <!-- LOGO -->

            <a href="index.php"
               class="flex items-center gap-3">

                <div class="w-12 h-12 rounded-full bg-white
                            flex items-center justify-center">

                    <span class="text-institution
                                 font-bold text-lg">
                        IM
                    </span>

                </div>

                <div>

                    <h1 class="font-bold text-lg">
                        ISTM & ISP
                    </h1>

                    <p class="text-xs text-gray-300">
                        Méthodiste de Mulongo
                    </p>

                </div>

            </a>


            <!-- MENU -->

            <nav class="hidden md:flex items-center gap-8">

                <a href="index.php"
                   class="hover:text-gold transition">
                    Accueil
                </a>

                <a href="actualites.php"
                   class="hover:text-gold transition">
                    Actualités
                </a>

                <a href="facultes.php"
                   class="text-gold font-semibold">
                    Facultés
                </a>

                <a href="admission.php"
                   class="hover:text-gold transition">
                    Admission
                </a>

                <a href="bibliotheque.php"
                   class="hover:text-gold transition">
                    Bibliothèque
                </a>

                <a href="contact.php"
                   class="hover:text-gold transition">
                    Contact
                </a>

            </nav>

        </div>

    </div>

</header>


<!-- ========================================================= -->
<!-- HERO -->
<!-- ========================================================= -->

<section class="relative bg-institution">

    <div class="absolute inset-0
                bg-gradient-to-r
                from-institution
                via-institution/90
                to-blue-900/70">
    </div>

    <div class="relative max-w-7xl mx-auto
                px-6 py-24">

        <!-- BREADCRUMB -->

        <div class="mb-6 text-sm text-blue-200">

            <a href="index.php"
               class="hover:text-white">
                Accueil
            </a>

            <span class="mx-2">/</span>

            <span class="text-gold">
                Facultés
            </span>

        </div>


        <h2 class="text-4xl md:text-6xl
                   font-bold text-white mb-6">

            Nos facultés

        </h2>


        <p class="max-w-3xl text-lg
                  text-blue-100">

            Découvrez les facultés et domaines de formation
            proposés par l'ISTM et l'ISP Méthodiste de Mulongo.

        </p>

    </div>

</section>


<!-- ========================================================= -->
<!-- FACULTÉS -->
<!-- ========================================================= -->

<section class="py-20">

    <div class="max-w-7xl mx-auto px-6">

        <!-- TITRE -->

        <div class="text-center mb-14">

            <span class="inline-block px-4 py-2
                         bg-blue-100
                         text-institution
                         rounded-full
                         font-semibold
                         text-sm">

                OFFRE ACADÉMIQUE

            </span>

            <h2 class="text-3xl md:text-4xl
                       font-bold
                       text-gray-900
                       mt-4">

                Facultés & domaines de formation

            </h2>

            <p class="max-w-2xl mx-auto
                      mt-4
                      text-gray-600">

                Explorez nos différentes facultés,
                leurs formations et les opportunités
                professionnelles offertes.

            </p>

        </div>


        <!-- LISTE DES FACULTÉS -->

        <?php if (count($facultes) > 0): ?>

            <div class="grid md:grid-cols-2
                        gap-8">

                <?php foreach ($facultes as $faculte): ?>

                    <article
                        class="bg-white rounded-2xl
                               shadow-lg
                               overflow-hidden
                               border border-gray-100
                               hover:-translate-y-2
                               hover:shadow-2xl
                               transition duration-300">


                        <!-- IMAGE -->

                        <div class="h-56
                                    bg-gradient-to-br
                                    from-institution
                                    to-blue-800
                                    relative">

                            <?php if (!empty($faculte['image'])): ?>

                                <img
                                    src="<?= htmlspecialchars($faculte['image']) ?>"
                                    alt="<?= htmlspecialchars($faculte['nom']) ?>"
                                    class="w-full h-full object-cover"
                                >

                            <?php else: ?>

                                <div class="w-full h-full
                                            flex items-center
                                            justify-center">

                                    <div class="text-center text-white">

                                        <div class="w-20 h-20
                                                    mx-auto mb-4
                                                    rounded-full
                                                    bg-white/10
                                                    flex items-center
                                                    justify-center">

                                            <svg
                                                class="w-10 h-10 text-gold"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24">

                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="1.5"
                                                    d="M12 14l9-5-9-5-9 5 9 5z"/>

                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="1.5"
                                                    d="M12 14l6.16-3.422A12.083 12.083 0 0118 15.5c0 1.657-2.686 3-6 3s-6-1.343-6-3c0-.343.053-.677.15-.997L12 14z"/>

                                            </svg>

                                        </div>

                                        <p class="font-semibold">
                                            <?= htmlspecialchars($faculte['institution_sigle']) ?>
                                        </p>

                                    </div>

                                </div>

                            <?php endif; ?>


                            <!-- SIGLE -->

                            <div class="absolute top-4 left-4">

                                <span class="px-4 py-2
                                             rounded-full
                                             bg-gold
                                             text-gray-900
                                             font-bold
                                             text-sm">

                                    <?= htmlspecialchars($faculte['institution_sigle']) ?>

                                </span>

                            </div>

                        </div>


                        <!-- CONTENU -->

                        <div class="p-7">

                            <p class="text-sm
                                      font-semibold
                                      text-gold
                                      uppercase
                                      tracking-wide
                                      mb-2">

                                <?= htmlspecialchars($faculte['institution_nom']) ?>

                            </p>


                            <h3 class="text-2xl
                                       font-bold
                                       text-institution
                                       mb-4">

                                <?= htmlspecialchars($faculte['nom']) ?>

                            </h3>


                            <p class="text-gray-600
                                      leading-relaxed
                                      mb-6">

                                <?= htmlspecialchars(
                                    $faculte['description']
                                ) ?>

                            </p>


                            <!-- BOUTON -->

                            <a
                                href="faculte-details.php?slug=<?= urlencode($faculte['slug']) ?>"
                                class="inline-flex
                                       items-center
                                       gap-2
                                       px-6 py-3
                                       rounded-lg
                                       bg-institution
                                       text-white
                                       font-semibold
                                       hover:bg-blue-900
                                       transition">

                                Voir les formations

                                <svg
                                    class="w-5 h-5"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 5l7 7-7 7"/>

                                </svg>

                            </a>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <!-- AUCUNE FACULTÉ -->

            <div class="text-center
                        bg-white
                        rounded-2xl
                        shadow
                        p-12">

                <h3 class="text-xl
                           font-bold
                           text-gray-800
                           mb-2">

                    Aucune faculté disponible

                </h3>

                <p class="text-gray-500">

                    Les facultés seront bientôt publiées.

                </p>

            </div>

        <?php endif; ?>

    </div>

</section>


<!-- ========================================================= -->
<!-- CTA -->
<!-- ========================================================= -->

<section class="bg-institution py-20">

    <div class="max-w-5xl mx-auto
                px-6 text-center">

        <h2 class="text-3xl md:text-4xl
                   font-bold text-white mb-5">

            Trouvez votre domaine de formation

        </h2>

        <p class="text-blue-100
                  max-w-2xl
                  mx-auto mb-8">

            Découvrez nos différentes formations et
            préparez votre avenir professionnel avec
            l'ISTM & l'ISP Méthodiste de Mulongo.

        </p>

        <a href="admission.php"
           class="inline-block
                  px-8 py-4
                  rounded-lg
                  bg-gold
                  text-gray-900
                  font-bold
                  hover:bg-yellow-400
                  transition">

            Commencer mon inscription

        </a>

    </div>

</section>


<!-- ========================================================= -->
<!-- FOOTER -->
<!-- ========================================================= -->

<footer class="bg-gray-950 text-gray-300">

    <div class="max-w-7xl mx-auto
                px-6 py-12">

        <div class="grid md:grid-cols-3 gap-10">

            <div>

                <h3 class="text-white
                           text-xl
                           font-bold
                           mb-4">

                    ISTM & ISP Méthodiste de Mulongo

                </h3>

                <p class="text-sm leading-relaxed">

                    La colline du savoir au service
                    de la formation et du développement.

                </p>

            </div>


            <div>

                <h3 class="text-white
                           font-semibold
                           mb-4">

                    Navigation

                </h3>

                <ul class="space-y-2 text-sm">

                    <li>
                        <a href="index.php"
                           class="hover:text-gold">
                            Accueil
                        </a>
                    </li>

                    <li>
                        <a href="facultes.php"
                           class="hover:text-gold">
                            Facultés
                        </a>
                    </li>

                    <li>
                        <a href="admission.php"
                           class="hover:text-gold">
                            Admission
                        </a>
                    </li>

                    <li>
                        <a href="contact.php"
                           class="hover:text-gold">
                            Contact
                        </a>
                    </li>

                </ul>

            </div>


            <div>

                <h3 class="text-white
                           font-semibold
                           mb-4">

                    Contact

                </h3>

                <p class="text-sm mb-2">
                    📍 Mulongo, Haut-Lomami
                </p>

                <p class="text-sm mb-2">
                    📧 contact@istmisp-mulongo.cd
                </p>

            </div>

        </div>


        <div class="border-t
                    border-gray-800
                    mt-10 pt-6
                    text-center
                    text-sm">

            © <?= date('Y') ?>
            ISTM & ISP Méthodiste de Mulongo.
            Tous droits réservés.

        </div>

    </div>

</footer>


</body>
</html>