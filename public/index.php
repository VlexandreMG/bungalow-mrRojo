<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';
use Bungalows\Verification;
use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\ValidationDemande;
use Bungalows\Bungalow;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => Verification::annulerLesReservationEnChevauchement(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /devis          calcule et affiche le devis, ou les refus
Flight::route('POST /devis', function () {
    $saisie = demande();          // champs du formulaire
    $jour = jourDuFormulaire();   // date du jour (simulation)

    // Instancier ValidationDemande avec la fonction checkDate()
    // Transformer arrivée et départ en dates AAAA-MM-JJ : null si ce n'est pas une vraie date (ex. 2027-02-30)
    $arrivee = Dates::lire($saisie['arrivee']);
    $depart = Dates::lire($saisie['depart']);

    $id_bungalow = $saisie['id_bungalow'];
    $bungalow = new Bungalow();
    $bung = $bungalow->getBungalowById($id_bungalow);
    
    $adulte = $saisie['adultes'];
    $enfant = $saisie['enfants'];

    $validation = new ValidationDemande();
    $erreurs = $validation->checkDate($arrivee, $depart, Dates::lire($jour));
    if ($erreurs === []) {
        $erreurs = array_merge(
            $validation->checkThirtyNight($arrivee, $depart),
            $validation->checkCapacite($enfant, $adulte, $bung),
    );
    }

    page([
        'saisie' => $saisie,
        'resultat' => $erreurs !== []
            ? ['erreurs' => $erreurs]
            : ['lignes' => [['Demande du ' . $jour, 'acceptable']]],
    ]);
});

//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation

Flight::start();
