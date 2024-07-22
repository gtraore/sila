IF OBJECT_ID('dbo.Remboursement', 'U') IS NOT NULL 
  DROP TABLE dbo.Remboursement;

IF OBJECT_ID('dbo.Encaissement', 'U') IS NOT NULL 
  DROP TABLE dbo.Encaissement;
  
IF OBJECT_ID('dbo.Facture', 'U') IS NOT NULL 
  DROP TABLE dbo.Facture;
  
IF OBJECT_ID('dbo.Frais', 'U') IS NOT NULL 
  DROP TABLE dbo.Frais;
  
IF OBJECT_ID('dbo.RelationParentEleve', 'U') IS NOT NULL 
  DROP TABLE dbo.RelationParentEleve;
  
IF OBJECT_ID('dbo.Parent', 'U') IS NOT NULL 
  DROP TABLE dbo.Parent;
  
IF OBJECT_ID('dbo.FicheSante', 'U') IS NOT NULL 
  DROP TABLE dbo.FicheSante;
  
IF OBJECT_ID('dbo.HistoriqueScolarite', 'U') IS NOT NULL 
  DROP TABLE dbo.HistoriqueScolarite;
  
IF OBJECT_ID('dbo.Inscription', 'U') IS NOT NULL 
  DROP TABLE dbo.Inscription;
  
IF OBJECT_ID('dbo.EleveExtension', 'U') IS NOT NULL 
  DROP TABLE dbo.EleveExtension;
  
IF OBJECT_ID('dbo.Eleve', 'U') IS NOT NULL 
  DROP TABLE dbo.Eleve;
  
IF OBJECT_ID('dbo.Classe', 'U') IS NOT NULL 
  DROP TABLE dbo.Classe;
  
IF OBJECT_ID('dbo.Professeur', 'U') IS NOT NULL 
  DROP TABLE dbo.Professeur;
  
IF OBJECT_ID('dbo.Niveau', 'U') IS NOT NULL 
  DROP TABLE dbo.Niveau;
  
IF OBJECT_ID('dbo.[Section]', 'U') IS NOT NULL 
  DROP TABLE dbo.[Section];
  
IF OBJECT_ID('dbo.AnneeScolaire', 'U') IS NOT NULL
  DROP TABLE dbo.AnneeScolaire; 

IF OBJECT_ID('dbo.RevisionFichier', 'U') IS NOT NULL
  DROP TABLE dbo.RevisionFichier; 
  
IF OBJECT_ID('dbo.Fichier', 'U') IS NOT NULL
  DROP TABLE dbo.Fichier; 
  
IF OBJECT_ID('dbo.AccesDossier', 'U') IS NOT NULL
  DROP TABLE dbo.AccesDossier; 
  
IF OBJECT_ID('dbo.Dossier', 'U') IS NOT NULL
  DROP TABLE dbo.Dossier; 
  
IF OBJECT_ID('dbo.UtilisateurExtension', 'U') IS NOT NULL
  DROP TABLE dbo.UtilisateurExtension; 

IF OBJECT_ID('dbo.Personnel', 'U') IS NOT NULL 
  DROP TABLE dbo.Personnel;
  
IF OBJECT_ID('dbo.Utilisateur', 'U') IS NOT NULL 
  DROP TABLE dbo.Utilisateur;
  
IF OBJECT_ID('dbo.Systeme', 'U') IS NOT NULL 
  DROP TABLE dbo.Systeme;
  
CREATE TABLE Systeme (
    Attribut varchar(60) NOT NULL,
    TypeDonnee varchar(60) NOT NULL,
    ValeurNumerique int,
    ValeurTextuelle varchar(1024),
    ValeurCalendriere datetime,
	ValeurBinaire varbinary(max),
    IdReference uniqueidentifier,
    DateCreation datetime NOT NULL
);
  
CREATE TABLE Utilisateur (
    Id uniqueidentifier NOT NULL DEFAULT newid(),
    Nom varchar(255) NOT NULL,
    Prenom varchar(255) NOT NULL,
    Type varchar(60) NOT NULL,
    Email varchar(255) NOT NULL,
    MotDePasse varchar(60) NOT NULL,
    Statut varchar(60) NOT NULL,
    DateCreation datetime NOT NULL,
    PRIMARY KEY (Id)
);
  
CREATE TABLE Personnel (
    Id uniqueidentifier NOT NULL DEFAULT newid(),
    IdUtilisateur uniqueidentifier NOT NULL,
    Identifiant varchar(255) NOT NULL,
    Acces varchar(60) NOT NULL,
    PRIMARY KEY (Id),    
    FOREIGN KEY (IdUtilisateur) REFERENCES Utilisateur(Id)
);

CREATE TABLE UtilisateurExtension (
    IdUtilisateur uniqueidentifier NOT NULL,
    Attribut varchar(60) NOT NULL,
    TypeDonnee varchar(60) NOT NULL,
    ValeurNumerique int,
    ValeurTextuelle varchar(1024),
    ValeurCalendriere datetime,
	ValeurBinaire varbinary(max),
    IdReference uniqueidentifier,
    DateCreation datetime NOT NULL,
	FOREIGN KEY (IdUtilisateur) REFERENCES Utilisateur(Id)
);

CREATE TABLE [Dossier] (
    Id uniqueidentifier NOT NULL DEFAULT NEWID(),
    Nom varchar(255) NOT NULL,
    IdDossier uniqueidentifier,
    Lien varchar(1024) NOT NULL,
    Statut int NOT NULL,
    DerniereModification datetime NOT NULL,
    DateCreation datetime NOT NULL,
    PRIMARY KEY (Id),
    FOREIGN KEY (IdDossier) REFERENCES [Dossier](Id)
);

CREATE TABLE [AccesDossier] (
    Id uniqueidentifier NOT NULL DEFAULT NEWID(),
    Acces varchar(60) NOT NULL,
    Mode varchar(60) NOT NULL,
    IdDossier uniqueidentifier NOT NULL,
    DateCreation datetime NOT NULL,
    PRIMARY KEY (Id),
    FOREIGN KEY (IdDossier) REFERENCES [Dossier](Id)
);

CREATE TABLE [Fichier] (
    Id uniqueidentifier NOT NULL DEFAULT NEWID(),
    Nom varchar(255) NOT NULL,
    Description varchar(1024),
    IdDossier uniqueidentifier NOT NULL,
    Type varchar(60) NOT NULL,
    Lien varchar(1024) NOT NULL,
    Statut int NOT NULL,
    DerniereModification datetime NOT NULL,
    DateCreation datetime NOT NULL,
    PRIMARY KEY (Id),
    FOREIGN KEY (IdDossier) REFERENCES [Dossier](Id)
);

CREATE TABLE [RevisionFichier] (
    Id uniqueidentifier NOT NULL DEFAULT NEWID(),
    IdFichier uniqueidentifier NOT NULL,
    NumeroRevision int NOT NULL,
    Lien varchar(1024) NOT NULL,
    DateCreation datetime NOT NULL,
    PRIMARY KEY (Id),
    FOREIGN KEY (IdFichier) REFERENCES [Fichier](Id)
);
  
CREATE TABLE AnneeScolaire (
    Id uniqueidentifier NOT NULL DEFAULT newid(),
    DateDebut datetime NOT NULL,
    DateFin datetime NOT NULL,
    Nom varchar(255) NOT NULL,
    Statut varchar(60) NOT NULL,
    DateCreation datetime NOT NULL,
    PRIMARY KEY (Id)
);

CREATE TABLE [Section] (
    Id uniqueidentifier NOT NULL DEFAULT newid(),
    Nom varchar(255) NOT NULL,
    Description varchar(1024),
    Statut varchar(60) NOT NULL,
    DateCreation datetime NOT NULL,
    PRIMARY KEY (Id)
);

CREATE TABLE Niveau (
    Id uniqueidentifier NOT NULL DEFAULT newid(),
    Nom varchar(255) NOT NULL,
    Description varchar(1024),
    IdSection uniqueidentifier NOT NULL,
    Statut varchar(60) NOT NULL,
    DateCreation datetime NOT NULL,
    PRIMARY KEY (Id),
	FOREIGN KEY (IdSection) REFERENCES [Section](Id)
);

CREATE TABLE Professeur (
    Id uniqueidentifier NOT NULL DEFAULT newid(),
    Prenoms varchar(255) NOT NULL,
    Nom varchar(255) NOT NULL,
    Mobilite varchar(255) NOT NULL,
    Discipline varchar(255) NOT NULL,
    IdSection uniqueidentifier NOT NULL,
    IdNiveau uniqueidentifier,
    Statut varchar(60) NOT NULL,
    DateCreation datetime NOT NULL,
    PRIMARY KEY (Id),
	FOREIGN KEY (IdSection) REFERENCES [Section](Id),
	FOREIGN KEY (IdNiveau) REFERENCES Niveau(Id)
);

CREATE TABLE Classe (
    Id uniqueidentifier NOT NULL DEFAULT newid(),
    Nom varchar(255) NOT NULL,
    Description varchar(1024),
    IdAnneeScolaire uniqueidentifier NOT NULL,
    IdNiveau uniqueidentifier NOT NULL,
    Capacite int NOT NULL,
    IdProfesseur uniqueidentifier,
    Statut varchar(60) NOT NULL,
    DateCreation datetime NOT NULL,
    PRIMARY KEY (Id),
	FOREIGN KEY (IdAnneeScolaire) REFERENCES AnneeScolaire(Id),
	FOREIGN KEY (IdNiveau) REFERENCES Niveau(Id),
	FOREIGN KEY (IdProfesseur) REFERENCES Professeur(Id)
);

CREATE TABLE Eleve (
    Id uniqueidentifier NOT NULL DEFAULT newid(),
    Matricule varchar(255) NOT NULL,
	Prenoms varchar(255) NOT NULL,
	Nom varchar(255) NOT NULL,
	Sexe varchar(60) NOT NULL,
	DateNaissance datetime NOT NULL,
	LieuNaissance varchar(255) NOT NULL,
	Nationalite varchar(255) NOT NULL,
	IdNiveau uniqueidentifier NOT NULL,
	ClasseActuelle uniqueidentifier,
	Statut varchar(60) NOT NULL,
	NomPrenomsContactUrgence varchar(255),
	TelephoneContactUrgence bigint,
    DateCreation datetime NOT NULL,
    PRIMARY KEY (Id),
	FOREIGN KEY (IdNiveau) REFERENCES Niveau(Id),
	FOREIGN KEY (ClasseActuelle) REFERENCES Classe(Id)
);

CREATE TABLE EleveExtension (
    IdEleve uniqueidentifier NOT NULL,
    Attribut varchar(60) NOT NULL,
    TypeDonnee varchar(60) NOT NULL,
    ValeurNumerique int,
    ValeurTextuelle varchar(1024),
    ValeurCalendriere datetime,
	ValeurBinaire varbinary(max),
    IdReference uniqueidentifier,
    DateCreation datetime NOT NULL,
	FOREIGN KEY (IdEleve) REFERENCES Eleve(Id)
);

CREATE TABLE Inscription (
    IdEleve uniqueidentifier NOT NULL,
	IdClasse uniqueidentifier NOT NULL,
	Statut varchar(60) NOT NULL,
    DateCreation datetime NOT NULL,
	FOREIGN KEY (IdEleve) REFERENCES Eleve(Id),
	FOREIGN KEY (IdClasse) REFERENCES Classe(Id)
);

CREATE TABLE HistoriqueScolarite (
    Id uniqueidentifier NOT NULL DEFAULT newid(),
    IdEleve uniqueidentifier NOT NULL,
	NomEtablissement varchar(255) NOT NULL,
	AnneeDebut int NOT NULL,
	AnneeFin int NOT NULL,
	[Section] varchar(255) NOT NULL,
	Niveau varchar(255) NOT NULL,
    DateCreation datetime NOT NULL,
    PRIMARY KEY (Id),
	FOREIGN KEY (IdEleve) REFERENCES Eleve(Id)
);

CREATE TABLE FicheSante (
    Id uniqueidentifier NOT NULL DEFAULT newid(),
    IdEleve uniqueidentifier NOT NULL,
	Poids varchar(255),
	Taille varchar(255),
	ProblemesMedicauxFamille varchar(1024),
	DifficultesEnfance varchar(1024),
	CrisesPaludisme varchar(1024),
	DifficultesParticulieresActuelles varchar(1024),
	TraitementMedicalActuel varchar(1024),
	MedecineTraditionnelle varchar(1024),
	InterventionsChirurgicales varchar(1024),
	MaladiesAnterieures varchar(1024),
	AllergiesMedicaments varchar(1024),
	AllergiesAliments varchar(1024),
	AutresAllergies varchar(1024),
	VaccinationsEffectuees varchar(1024),
	NomCompletMedecin varchar(255),
	AdresseMedecin varchar(255),
	TelephoneMedecin bigint,
	EtablissementSoinsSouhaite varchar(255),
    DateCreation datetime NOT NULL,
    PRIMARY KEY (Id),
	FOREIGN KEY (IdEleve) REFERENCES Eleve(Id)
);
  
CREATE TABLE Parent (
    Id uniqueidentifier NOT NULL DEFAULT newid(),
	Prenoms varchar(255) NOT NULL,
	Nom varchar(255) NOT NULL,
	Nationalite varchar(255) NOT NULL,
	Profession varchar(255) NOT NULL,
	Adresse varchar(1024) NOT NULL,
	TelephonePortable bigint NOT NULL,
	TelephoneFixe bigint,
	Email varchar(255),
    Statut varchar(60) NOT NULL,
    DateCreation datetime NOT NULL,
    PRIMARY KEY (Id)
);

CREATE TABLE RelationParentEleve (
    IdParent uniqueidentifier NOT NULL,
    IdEleve uniqueidentifier NOT NULL,
	Type varchar(60) NOT NULL,
    DateCreation datetime NOT NULL,
	FOREIGN KEY (IdParent) REFERENCES Parent(Id),
	FOREIGN KEY (IdEleve) REFERENCES Eleve(Id)
);

CREATE TABLE Frais (
    Id uniqueidentifier NOT NULL DEFAULT newid(),
	Type varchar(60) NOT NULL,
	Nom varchar(255) NOT NULL,
	Montant bigint NOT NULL,
	Frequence varchar(60) NOT NULL,
	IdSection uniqueidentifier NOT NULL,
	IdNiveau uniqueidentifier,
	IdAnneeScolaire uniqueidentifier NOT NULL,
    Statut varchar(60) NOT NULL,
    DateCreation datetime NOT NULL,
    PRIMARY KEY (Id),
	FOREIGN KEY (IdSection) REFERENCES [Section](Id),
	FOREIGN KEY (IdNiveau) REFERENCES Niveau(Id),
	FOREIGN KEY (IdAnneeScolaire) REFERENCES AnneeScolaire(Id)
);

CREATE TABLE Facture (
    Id uniqueidentifier NOT NULL DEFAULT newid(),
	IdEleve uniqueidentifier NOT NULL,
	IdFrais uniqueidentifier NOT NULL,
	Reduction int NOT NULL,
	PartParent bigint NOT NULL,
	PartAmbassade bigint NOT NULL,
	Montant bigint NOT NULL,
	Reliquat bigint NOT NULL,
	Surplus bigint NOT NULL,
    Statut varchar(60) NOT NULL,
    DateCreation datetime NOT NULL,
    PRIMARY KEY (Id),
	FOREIGN KEY (IdEleve) REFERENCES Eleve(Id),
	FOREIGN KEY (IdFrais) REFERENCES Frais(Id)
);

CREATE TABLE Encaissement (
    Id uniqueidentifier NOT NULL DEFAULT newid(),
	IdFacture uniqueidentifier NOT NULL,
	Montant bigint NOT NULL,
	TypePaiement varchar(60) NOT NULL,
	Apparie int NOT NULL DEFAULT 0,
    ReferenceExterne varchar(255),
	DateReference datetime,
    NumeroAnnee varchar(60),
    Statut varchar(60) NOT NULL,
    DateCreation datetime NOT NULL,
    PRIMARY KEY (Id),
	FOREIGN KEY (IdFacture) REFERENCES Facture(Id)
);

CREATE TABLE Remboursement (
    Id uniqueidentifier NOT NULL DEFAULT newid(),
	IdFacture uniqueidentifier NOT NULL,
	Montant bigint NOT NULL,
    Statut varchar(60) NOT NULL,
    DateCreation datetime NOT NULL,
    PRIMARY KEY (Id),
	FOREIGN KEY (IdFacture) REFERENCES Facture(Id)
);
