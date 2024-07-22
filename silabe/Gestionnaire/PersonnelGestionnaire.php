<?php	
    class PersonnelGestionnaire {
		
		private $personnelConnexion;
		private $utilisateurConnexion;
		
		public function __construct() {
			$this->personnelConnexion = new PersonnelConnexion();
			$this->utilisateurConnexion = new UtilisateurConnexion();
		}
		
		public function __destruct() {
			$this->personnelConnexion = null;
			$this->utilisateurConnexion = null;
		}
		
		public function existeEmail($email) {
			
			return $this->utilisateurConnexion->existeEmail($email);
		}
		
		public function existeIdentifiant($identifiant) {
			
			return $this->personnelConnexion->existeIdentifiant($identifiant);
		}
		
		public function existeAutreEmail($email, $idUtilisateur) {
			
			return $this->utilisateurConnexion->existeAutreEmail($email, $idUtilisateur);
		}
		
		public function existeAutreIdentifiant($identifiant, $idPersonnel) {
			
			return $this->personnelConnexion->existeAutreIdentifiant($identifiant, $idPersonnel);
		}
		
		public function ajouterActivite($idUtilisateur, $activite, $adresseIP, $details) {
			
			return $this->utilisateurConnexion->ajouterActivite($idUtilisateur, $activite, $adresseIP, $details);
		}
		
		public function obtenirActivite($numPage, $ligneParPage, $activite, $identifiant) {
			
			return $this->utilisateurConnexion->obtenirActivite($numPage, $ligneParPage, $activite, $identifiant);
		}
		
		public function obtenirNombreActivites($activite, $identifiant) {
			
			return $this->utilisateurConnexion->obtenirNombreActivites($activite, $identifiant);
		}
		
		public function obtenirFiltreActivites() {
			
			return $this->utilisateurConnexion->obtenirFiltreActivites();
		}
		
		public function obtenirFiltreIdentifiants() {
			
			return $this->utilisateurConnexion->obtenirFiltreIdentifiants();
		}
		
		public function creerPersonnel($personnel) {
			
			$utilisateur = new Utilisateur("",
			$personnel->obtenirNom(),
			$personnel->obtenirPrenom(),
			"personnel",
			$personnel->obtenirEmail(),
			$personnel->obtenirMotDePasse(),
			$personnel->obtenirStatut());
			
			$utilisateur = $this->utilisateurConnexion->ajouterUtilisateur($utilisateur);
			
			$personnel->modifierIdUtilisateur($utilisateur->obtenirId());
			
			$personnel = $this->personnelConnexion->ajouterPersonnel($personnel);
			
			return $personnel;
		}
		
		public function modifierPersonnel($personnel) {
			
			$personnel = $this->personnelConnexion->modifierPersonnel($personnel);
			
			$utilisateur = new Utilisateur($personnel->obtenirIdUtilisateur(),
			$personnel->obtenirNom(),
			$personnel->obtenirPrenom(),
			"personnel",
			$personnel->obtenirEmail(),
			$personnel->obtenirMotDePasse(),
			$personnel->obtenirStatut());
			
			$utilisateur = $this->utilisateurConnexion->modifierUtilisateur($utilisateur);
			
			return $personnel;
		}
		
		public function modifierPersonnelAvecMDP($personnel) {
			
			$personnel = $this->personnelConnexion->modifierPersonnel($personnel);
			
			$utilisateur = new Utilisateur($personnel->obtenirIdUtilisateur(),
			$personnel->obtenirNom(),
			$personnel->obtenirPrenom(),
			"personnel",
			$personnel->obtenirEmail(),
			$personnel->obtenirMotDePasse(),
			$personnel->obtenirStatut());
			
			$utilisateur = $this->utilisateurConnexion->modifierUtilisateurAvecMDP($utilisateur);
			
			return $personnel;
		}
		
		public function obtenirPersonnelParIdentifiant($identifiant) {
			
			$personnel = $this->personnelConnexion->obtenirPersonnelParIdentifiant($identifiant);
			
			if($personnel != null){
				$utilisateur = $this->utilisateurConnexion->obtenirUtilisateurParId($personnel->obtenirIdUtilisateur());
				
				$personnel->modifierNom($utilisateur->obtenirNom());
				$personnel->modifierPrenom($utilisateur->obtenirPrenom());
				$personnel->modifierEmail($utilisateur->obtenirEmail());
				$personnel->modifierMotDePasse($utilisateur->obtenirMotDePasse());
				$personnel->modifierStatut($utilisateur->obtenirStatut());
			}
			
			return $personnel;
		}
		
		public function obtenirPersonnelParId($id) {
			
			$personnel = $this->personnelConnexion->obtenirPersonnelParId($id);
			
			if($personnel != null){
				$utilisateur = $this->utilisateurConnexion->obtenirUtilisateurParId($personnel->obtenirIdUtilisateur());
				
				$personnel->modifierNom($utilisateur->obtenirNom());
				$personnel->modifierPrenom($utilisateur->obtenirPrenom());
				$personnel->modifierEmail($utilisateur->obtenirEmail());
				$personnel->modifierMotDePasse($utilisateur->obtenirMotDePasse());
				$personnel->modifierStatut($utilisateur->obtenirStatut());
			}
			
			return $personnel;
		}
		
		public function obtenirPersonnelParIdUtilisateur($id) {
			
			$personnel = $this->personnelConnexion->obtenirPersonnelParIdUtilisateur($id);
			
			if($personnel != null){
				$utilisateur = $this->utilisateurConnexion->obtenirUtilisateurParId($personnel->obtenirIdUtilisateur());
				
				$personnel->modifierNom($utilisateur->obtenirNom());
				$personnel->modifierPrenom($utilisateur->obtenirPrenom());
				$personnel->modifierEmail($utilisateur->obtenirEmail());
				$personnel->modifierMotDePasse($utilisateur->obtenirMotDePasse());
				$personnel->modifierStatut($utilisateur->obtenirStatut());
			}
			
			return $personnel;
		}
		
		public function obtenirListePersonnel($Statut) {
			
			$listePersonnel = array();
			
			$listeIntermediaire = $this->personnelConnexion->obtenirPersonnelListe();
			
			foreach ($listeIntermediaire as $personnel){
				$utilisateur = $this->utilisateurConnexion->obtenirUtilisateurParId($personnel->obtenirIdUtilisateur());
				
				if($utilisateur->obtenirStatut() == $Statut){
				
					$personnel->modifierNom($utilisateur->obtenirNom());
					$personnel->modifierPrenom($utilisateur->obtenirPrenom());
					$personnel->modifierEmail($utilisateur->obtenirEmail());
					$personnel->modifierMotDePasse($utilisateur->obtenirMotDePasse());
					$personnel->modifierStatut($utilisateur->obtenirStatut());
				
					$listePersonnel[$personnel->obtenirId()] = $personnel;
				}
			}
			
			return $listePersonnel;
		}
	}
?>
