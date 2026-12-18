<?php
namespace Bungalows;

class Bungalow {
    // Avoir le bungalow en question via l'id
    // Retourne la ligne ['id', 'nom', 'capacite', 'prix_base'], ou null si le bungalow n'existe pas
    public function getBungalowById(int $id_bungalow): ?array {
        // Ouvrir la connexion
        $db = Base::ouvrir();

        // PrepareStatement, avec un SELECT * FROM bungalow WHERE id = :id
        // (paramètre lié :id au lieu de mettre $id_bungalow directement dans le texte SQL)
        $statement = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
        $statement->execute(['id' => $id_bungalow]);

        // On retourne la ligne trouvée (fetch() renvoie false si aucune ligne : on le transforme en null)
        $bungalow = $statement->fetch();
        return $bungalow === false ? null : $bungalow;
    }
}
