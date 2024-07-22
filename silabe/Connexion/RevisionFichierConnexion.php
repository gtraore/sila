<?php
    class RevisionFichierConnexion {

        private $objetConnexion;
        private $insererRevisionFichierRequete;
        private $obtenirRevisionFichierRequete;
        private $obtenirRevisionFichierParIdRequete;
        private $obtenirRevisionFichierListeRequete;
        private $modifierRevisionFichierRequete;
        private $obtenirListeRevisionsFichierParFichierRequete;
        private $supprimerRevisionFichierRequete;

        public function __construct() {
            $this->objetConnexion = Connexion::RetounerConnexion();

            $this->insererRevisionFichierRequete = $this->objetConnexion->prepare("INSERT RevisionFichier (IdFichier, NumeroRevision, Lien, DateCreation) OUTPUT inserted.Id VALUES (?, ?, ?, getdate())");

            $this->obtenirRevisionFichierRequete = $this->objetConnexion->prepare("SELECT Id, IdFichier, NumeroRevision, Lien, DateCreation FROM RevisionFichier WHERE IdFichier = ? AND NumeroRevision = ?");

            $this->obtenirRevisionFichierParIdRequete = $this->objetConnexion->prepare("SELECT Id, IdFichier, NumeroRevision, Lien, DateCreation FROM RevisionFichier WHERE Id = ?");

            $this->obtenirRevisionFichierListeRequete = $this->objetConnexion->prepare("SELECT Id, IdFichier, NumeroRevision, Lien, DateCreation FROM RevisionFichier ORDER BY DateCreation DESC");
			
            $this->modifierRevisionFichierRequete = $this->objetConnexion->prepare(
                "UPDATE RevisionFichier ".
                "SET IdFichier = ?, NumeroRevision = ?, Lien = ? ".
                "WHERE Id = ?"
            );

            $this->obtenirListeRevisionsFichierParFichierRequete = $this->objetConnexion->prepare("SELECT Id, IdFichier, NumeroRevision, Lien, DateCreation FROM RevisionFichier WHERE IdFichier = ? ORDER BY DateCreation DESC");

            $this->supprimerRevisionFichierRequete = $this->objetConnexion->prepare("DELETE FROM RevisionFichier WHERE IdFichier = ? AND NumeroRevision = ?");
        }
        
        public function __destruct() {
            $this->objetConnexion = null;
        }
        
        public function ajouterRevisionFichier($revisionFichier) {
            $this->insererRevisionFichierRequete->execute(array(
                $revisionFichier->obtenirIdFichier(), 
                $revisionFichier->obtenirNumeroRevision(), 
                $revisionFichier->obtenirLien()
            ));
            $result = $this->insererRevisionFichierRequete->fetch(PDO::FETCH_ASSOC);
            return $revisionFichier->modifierId($result['Id']);
        }
        
        public function obtenirRevisionFichier($idFichier, $numero) { 
            $revisionFichier = null;
            $this->obtenirRevisionFichierRequete->execute(array($idFichier, $numero));
            $result = $this->obtenirRevisionFichierRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {
                $revisionFichier = RevisionFichier::create()
                                    ->modifierId($result['Id'])
                                    ->modifierIdFichier($result['IdFichier'])
                                    ->modifierNumeroRevision($result['NumeroRevision'])
                                    ->modifierLien($result['Lien']);
            }
            return $revisionFichier;
        }
        
        public function obtenirRevisionFichierParId($idRevisionFichier) { 
            $revisionFichier = null;
            $this->obtenirRevisionFichierParIdRequete->execute(array($idRevisionFichier));
            $result = $this->obtenirRevisionFichierParIdRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {
                $revisionFichier = RevisionFichier::create()
                                    ->modifierId($result['Id'])
                                    ->modifierIdFichier($result['IdFichier'])
                                    ->modifierNumeroRevision($result['NumeroRevision'])
                                    ->modifierLien($result['Lien']);
            }
            return $revisionFichier;
        }
        
        public function obtenirRevisionFichierListe() { 
            $revisionFichierListe = array();
            $this->obtenirRevisionFichierListeRequete->execute();
            while ($result = $this->obtenirRevisionFichierListeRequete->fetch(PDO::FETCH_ASSOC))
            {
                $revisionFichier = RevisionFichier::create()
                                    ->modifierId($result['Id'])
                                    ->modifierIdFichier($result['IdFichier'])
                                    ->modifierNumeroRevision($result['NumeroRevision'])
                                    ->modifierLien($result['Lien'])
                                    ->modifierDateCreation($result['DateCreation']);
                $revisionFichierListe[$result['Id']] = $revisionFichier;
            }
            return $revisionFichierListe;
        }
        
        public function obtenirListeRevisionsFichierParFichier($idFichier) { 
            $revisionFichierListe = array();
            $this->obtenirListeRevisionsFichierParFichierRequete->execute(array($idFichier));
            while ($result = $this->obtenirListeRevisionsFichierParFichierRequete->fetch(PDO::FETCH_ASSOC))
            {
                $revisionFichier = RevisionFichier::create()
                                    ->modifierId($result['Id'])
                                    ->modifierIdFichier($result['IdFichier'])
                                    ->modifierNumeroRevision($result['NumeroRevision'])
                                    ->modifierLien($result['Lien'])
                                    ->modifierDateCreation($result['DateCreation']);
                $revisionFichierListe[$result['Id']] = $revisionFichier;
            }
            return $revisionFichierListe;
        }

        public function modifierRevisionFichier($revisionFichier) { 
            $this->modifierRevisionFichierRequete->execute(array(
                $revisionFichier->obtenirIdFichier(),
                $revisionFichier->obtenirNumeroRevision(), 
                $revisionFichier->obtenirLien(),
                $revisionFichier->obtenirId()
            ));
            return $revisionFichier;
        }

        public function supprimerRevisionFichier($id, $numero) {
            $this->supprimerRevisionFichierRequete->execute(array($id, $numero));
            return $id;
        }
    }
?>
