<?php
    class ParentConnexion {
		
        private $objetConnexion;
        private $insererParentRequete;
        private $obtenirParentParIdRequete;
        private $obtenirParentParInfosRequete;
        private $obtenirParentListeRequete;
		private $obtenirParentListePourEleveRequete;
        private $obtenirParentInactifListeRequete;
        private $modifierParentRequete;
		
		private $ajouterRelationParentRequete;
		private $obtenirRelationParentParTypeRequete;
		private $obtenirListeRelationParentRequete;
		private $supprimerRelationParentRequete;
		private $supprimerParentRequete;

        public function __construct() {
            $this->objetConnexion = Connexion::RetounerConnexion();

            $this->insererParentRequete = $this->objetConnexion->prepare("INSERT Parent (Nom, Prenoms, Nationalite, Profession, Adresse, TelephonePortable, TelephoneFixe, Email, Statut, DateCreation) OUTPUT inserted.Id VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, getdate())");

            $this->obtenirParentParIdRequete = $this->objetConnexion->prepare("SELECT Id, Nom, Prenoms, Nationalite, Profession, Adresse, TelephonePortable, TelephoneFixe, Email, Statut, DateCreation FROM Parent WHERE Id = ?");

            $this->obtenirParentParInfosRequete = $this->objetConnexion->prepare("SELECT Id, Nom, Prenoms, Nationalite, Profession, Adresse, TelephonePortable, TelephoneFixe, Email, Statut, DateCreation FROM Parent WHERE Nom = ? AND Prenoms = ? AND (TelephonePortable = ? OR TelephoneFixe = ?)");

            $this->obtenirParentListeRequete = $this->objetConnexion->prepare("SELECT Id, Nom, Prenoms, Nationalite, Profession, Adresse, TelephonePortable, TelephoneFixe, Email, Statut, DateCreation FROM Parent WHERE Statut = 'actif' ORDER BY Nom");

            $this->obtenirParentListePourEleveRequete = $this->objetConnexion->prepare("SELECT Id, Nom, Prenoms, Nationalite, Profession, Adresse, TelephonePortable, TelephoneFixe, Email, Statut, DateCreation FROM Parent WHERE Statut = 'actif' AND Id NOT IN (SELECT IdParent FROM RelationParentEleve WHERE IdEleve = ?) ORDER BY Nom");

            $this->obtenirParentInactifListeRequete = $this->objetConnexion->prepare("SELECT Id, Nom, Prenoms, Nationalite, Profession, Adresse, TelephonePortable, TelephoneFixe, Email, Statut, DateCreation FROM Parent WHERE Statut = 'inactif' ORDER BY Nom");

            $this->modifierParentRequete = $this->objetConnexion->prepare("UPDATE Parent SET Nom = ?, Prenoms = ?, Nationalite = ?, Profession = ?, Adresse = ?, TelephonePortable = ?, TelephoneFixe = ?, Email = ?, Statut = ? WHERE Id = ?");
			
            $this->ajouterRelationParentRequete = $this->objetConnexion->prepare("INSERT RelationParentEleve (IdParent, IdEleve, Type, DateCreation) VALUES (?, ?, ?, getdate())");

            $this->obtenirRelationParentParTypeRequete = $this->objetConnexion->prepare("SELECT IdParent, IdEleve, Type, DateCreation FROM RelationParentEleve WHERE IdParent = ? AND Type = ?");

            $this->obtenirListeRelationParentRequete = $this->objetConnexion->prepare("SELECT IdParent, IdEleve, Type, DateCreation FROM RelationParentEleve WHERE IdParent = ?");

            $this->supprimerRelationParentRequete = $this->objetConnexion->prepare("DELETE FROM RelationParentEleve WHERE IdParent = ?");
			
			$this->supprimerParentRequete = $this->objetConnexion->prepare("DELETE FROM RelationParentEleve WHERE IdParent = ?;DELETE FROM Parent WHERE Id = ?");
        }
        
        public function __destruct() {
            $this->objetConnexion = null;
        }
        
        public function ajouterParent($parent) {
            $this->insererParentRequete->execute(array(
                $parent->obtenirNom(), 
                $parent->obtenirPrenoms(), 
                $parent->obtenirNationalite(),
				$parent->obtenirProfession(), 
                $parent->obtenirAdresse() ? $parent->obtenirAdresse() : "", 
                $parent->obtenirTelephonePortable() ? $parent->obtenirTelephonePortable() : 0,
				$parent->obtenirTelephoneFixe() ? $parent->obtenirTelephoneFixe() : 0, 
                $parent->obtenirEmail() ? $parent->obtenirEmail() : "", 
                $parent->obtenirStatut()
            ));
            $result = $this->insererParentRequete->fetch(PDO::FETCH_ASSOC);
            return $parent->modifierId($result['Id']);
        }
        
        public function obtenirParentParId($idParent) { 
            $parent = null;
            $this->obtenirParentParIdRequete->execute(array($idParent));
            $result = $this->obtenirParentParIdRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {
                $parent = ParentDEleve::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierPrenoms($result['Prenoms'])
                                    ->modifierNationalite($result['Nationalite'])
									->modifierProfession($result['Profession'])
                                    ->modifierAdresse($result['Adresse'])
                                    ->modifierTelephonePortable($result['TelephonePortable'])
                                    ->modifierTelephoneFixe($result['TelephoneFixe'])
                                    ->modifierEmail($result['Email'])
									->modifierStatut($result['Statut']);
            }
            return $parent;
        }
        
        public function obtenirParentParInfos($nomParent, $prenomsParent, $telParent) { 
            $parent = null;
            $this->obtenirParentParInfosRequete->execute(array(
                $nomParent,
                $prenomsParent,
                $telParent,
                $telParent
            ));
            $result = $this->obtenirParentParInfosRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {
                $parent = ParentDEleve::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierPrenoms($result['Prenoms'])
                                    ->modifierNationalite($result['Nationalite'])
									->modifierProfession($result['Profession'])
                                    ->modifierAdresse($result['Adresse'])
                                    ->modifierTelephonePortable($result['TelephonePortable'])
                                    ->modifierTelephoneFixe($result['TelephoneFixe'])
                                    ->modifierEmail($result['Email'])
									->modifierStatut($result['Statut']);
            }
            return $parent;
        }

        public function obtenirParentListe() { 
            $parentListe = array();
            $this->obtenirParentListeRequete->execute();
            while ($result = $this->obtenirParentListeRequete->fetch(PDO::FETCH_ASSOC))
            {
                $parent = ParentDEleve::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierPrenoms($result['Prenoms'])
                                    ->modifierNationalite($result['Nationalite'])
									->modifierProfession($result['Profession'])
                                    ->modifierAdresse($result['Adresse'])
                                    ->modifierTelephonePortable($result['TelephonePortable'])
                                    ->modifierTelephoneFixe($result['TelephoneFixe'])
                                    ->modifierEmail($result['Email'])
									->modifierStatut($result['Statut']);
                $parentListe[$result['Id']] = $parent;
            }
            return $parentListe;
        }
        
        public function obtenirParentListePourEleve($idEleve) { 
            $parentListe = array();
            $this->obtenirParentListePourEleveRequete->execute(array(
                $idEleve
            ));
            while ($result = $this->obtenirParentListePourEleveRequete->fetch(PDO::FETCH_ASSOC))
            {
                $parent = ParentDEleve::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierPrenoms($result['Prenoms'])
                                    ->modifierNationalite($result['Nationalite'])
									->modifierProfession($result['Profession'])
                                    ->modifierAdresse($result['Adresse'])
                                    ->modifierTelephonePortable($result['TelephonePortable'])
                                    ->modifierTelephoneFixe($result['TelephoneFixe'])
                                    ->modifierEmail($result['Email'])
									->modifierStatut($result['Statut']);
                $parentListe[$result['Id']] = $parent;
            }
            return $parentListe;
        }
        
        public function obtenirParentInactifListe() { 
            $parentListe = array();
            $this->obtenirParentInactifListeRequete->execute();
            while ($result = $this->obtenirParentInactifListeRequete->fetch(PDO::FETCH_ASSOC))
            {
                $parent = ParentDEleve::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierPrenoms($result['Prenoms'])
                                    ->modifierNationalite($result['Nationalite'])
									->modifierProfession($result['Profession'])
                                    ->modifierAdresse($result['Adresse'])
                                    ->modifierTelephonePortable($result['TelephonePortable'])
                                    ->modifierTelephoneFixe($result['TelephoneFixe'])
                                    ->modifierEmail($result['Email'])
									->modifierStatut($result['Statut']);
                $parentListe[$result['Id']] = $parent;
            }
            return $parentListe;
        }
        
        public function modifierParent($parent) { 
            $this->modifierParentRequete->execute(array(
                $parent->obtenirNom(), 
                $parent->obtenirPrenoms(), 
                $parent->obtenirNationalite(),
				$parent->obtenirProfession(), 
                $parent->obtenirAdresse() ? $parent->obtenirAdresse() : "", 
                $parent->obtenirTelephonePortable() ? $parent->obtenirTelephonePortable() : 0,
				$parent->obtenirTelephoneFixe() ? $parent->obtenirTelephoneFixe() : 0, 
                $parent->obtenirEmail() ? $parent->obtenirEmail() : "", 
                $parent->obtenirStatut(),
                $parent->obtenirId()
            ));
            return $parent;
        }
        
        public function ajouterRelationParent($relationParentEleve) {
            $this->ajouterRelationParentRequete->execute(array(
                $relationParentEleve->obtenirIdParent(), 
                $relationParentEleve->obtenirIdEleve(), 
                $relationParentEleve->obtenirType()
            ));
            return $relationParentEleve;
        }
        
        public function obtenirRelationParentParType($idParent, $type) {
            $relationParentListe = array();
            $this->obtenirRelationParentParTypeRequete->execute(array(
                $idParent,
                $type
            ));
			$index = 0;
            while ($result = $this->obtenirRelationParentParTypeRequete->fetch(PDO::FETCH_ASSOC))
            {
                $relationParentEleve = RelationParentEleve::create()
                                    ->modifierIdParent($result['IdParent'])
                                    ->modifierIdEleve($result['IdEleve'])
                                    ->modifierType($result['Type']);
				$index++;
                $relationParentListe[$index] = $relationParentEleve;
            }
            return $relationParentListe;
        }
        
        public function obtenirListeRelationParent($idParent) {
            $relationParentListe = array();
            $this->obtenirListeRelationParentRequete->execute(array(
                $idParent
            ));
			$index = 0;
            while ($result = $this->obtenirListeRelationParentRequete->fetch(PDO::FETCH_ASSOC))
            {
                $relationParentEleve = RelationParentEleve::create()
                                    ->modifierIdParent($result['IdParent'])
                                    ->modifierIdEleve($result['IdEleve'])
                                    ->modifierType($result['Type']);
				$index++;
                $relationParentListe[$index] = $relationParentEleve;
            }
            return $relationParentListe;
        }
        
        public function supprimerRelationParent($idParent) {
            $this->supprimerRelationParentRequete->execute(array(
                $idParent
            ));
            return $idParent;
        }
        
        public function supprimerParent($idParent) {
            $this->supprimerParentRequete->execute(array(
                $idParent,
                $idParent
            ));
        }

		public function construireListeParentsRequete($critere, $condition) {
			
			if (isset($critere->liste)) {
				$requeteSQL = "SELECT Id, Nom, Prenoms, Nationalite, Profession, Adresse, TelephonePortable, TelephoneFixe, Email, Statut, DateCreation";
			} else {
				$requeteSQL = "SELECT COUNT(*) AS Nombre";
			}
			
			$requeteSQL = $requeteSQL .	" FROM Parent WHERE 1=1";

			if (isset($critere->id)) {
				$requeteSQL = $requeteSQL . " AND Id = :id ";
			}
			if (isset($critere->nom)) {
				$critere->nom = '%' . $critere->nom . '%';
				$requeteSQL = $requeteSQL . " AND Nom LIKE :nom ";
			}
			if (isset($critere->prenoms)) {
				$critere->prenoms = '%' . $critere->prenoms . '%';
				$requeteSQL = $requeteSQL . " AND Prenoms LIKE :prenoms ";
			}
			if (isset($critere->nationalite)) {
				$requeteSQL = $requeteSQL . " AND Nationalite = :nationalite ";
			}
			if (isset($critere->statut)) {
				$requeteSQL = $requeteSQL . " AND Statut = :statut ";
			}
			if (isset($critere->profession)) {
				$critere->profession = '%' . $critere->profession . '%';
				$requeteSQL = $requeteSQL . " AND Profession LIKE :profession ";
			}
			if (isset($critere->adresse)) {
				$critere->adresse = '%' . $critere->adresse . '%';
				$requeteSQL = $requeteSQL . " AND Adresse LIKE :adresse ";
			}
			if (isset($critere->telephonePortable)) {
				$critere->telephonePortable = '%' . $critere->telephonePortable . '%';
				$requeteSQL = $requeteSQL . " AND TelephonePortable LIKE :telephonePortable ";
			}
			if (isset($critere->telephoneFixe)) {
				$critere->telephoneFixe = '%' . $critere->telephoneFixe . '%';
				$requeteSQL = $requeteSQL . " AND TelephoneFixe LIKE :telephoneFixe ";
			}
			if (isset($critere->email)) {
				$critere->email = '%' . $critere->email . '%';
				$requeteSQL = $requeteSQL . " AND Email LIKE :email ";
			}
			if (isset($critere->liste)) {
				$requeteSQL = $requeteSQL . " ORDER BY Nom ";
			}
			if (isset($critere->ligneParPage)) {
				$requeteSQL = $requeteSQL . " OFFSET :poffset ROWS FETCH NEXT :perpage ROWS ONLY";
			}
			
			$requete = $this->objetConnexion->prepare($requeteSQL);

			if (isset($critere->id)) {
				$requete->bindValue(':id', $critere->id, PDO::PARAM_STR);
			}
			if (isset($critere->nom)) {
				$requete->bindValue(':nom', $critere->nom, PDO::PARAM_STR);
			}
			if (isset($critere->prenoms)) {
				$requete->bindValue(':prenoms', $critere->prenoms, PDO::PARAM_STR);
			}
			if (isset($critere->nationalite)) {
				$requete->bindValue(':nationalite', $critere->nationalite, PDO::PARAM_STR);
			}
			if (isset($critere->statut)) {
				$requete->bindValue(':statut', $critere->statut, PDO::PARAM_STR);
			}
			if (isset($critere->profession)) {
				$requete->bindValue(':profession', $critere->profession, PDO::PARAM_STR);
			}
			if (isset($critere->adresse)) {
				$requete->bindValue(':adresse', $critere->adresse, PDO::PARAM_STR);
			}
			if (isset($critere->telephonePortable)) {
				$requete->bindValue(':telephonePortable', $critere->telephonePortable, PDO::PARAM_STR);
			}
			if (isset($critere->telephoneFixe)) {
				$requete->bindValue(':telephoneFixe', $critere->telephoneFixe, PDO::PARAM_STR);
			}
			if (isset($critere->email)) {
				$requete->bindValue(':email', $critere->email, PDO::PARAM_STR);
			}
			if (isset($critere->ligneParPage)) {
				$requete->bindValue(':poffset', ($critere->numPage - 1) * $critere->ligneParPage, PDO::PARAM_INT);
				$requete->bindValue(':perpage', $critere->ligneParPage, PDO::PARAM_INT);
			}
			return $requete;
		}

		public function obtenirNombreParentsFiltre($critere) {
			$requete = $this->construireListeParentsRequete($critere, null);
			$requete->execute();
			$result = $requete->fetch(PDO::FETCH_ASSOC);
			$requete = null;
			return $result['Nombre'];
		}
		
		public function obtenirListeParentsFiltre($critere) { 
			$parentListe = array();
			$critere->liste = true;
			$requete = $this->construireListeParentsRequete($critere, null);
			$requete->execute();
			while ($result = $requete->fetch(PDO::FETCH_ASSOC))
			{
				$parentListe[$result['Id']] = $this->convertirEnParent($result);
			}
			$requete = null;
			return $parentListe;
		}
		
		private function convertirEnParent($result) {
			return $result == null ? null : ParentDEleve::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierPrenoms($result['Prenoms'])
                                    ->modifierNationalite($result['Nationalite'])
									->modifierProfession($result['Profession'])
                                    ->modifierAdresse($result['Adresse'])
                                    ->modifierTelephonePortable($result['TelephonePortable'])
                                    ->modifierTelephoneFixe($result['TelephoneFixe'])
                                    ->modifierEmail($result['Email'])
									->modifierStatut($result['Statut']);
		}
	}
?>
