DECLARE @DossierRacine uniqueidentifier;
DECLARE @DernierId uniqueidentifier;
DECLARE @EtatFinanId uniqueidentifier;

IF OBJECT_ID('dbo.RevisionFichier', 'U') IS NOT NULL
  DROP TABLE dbo.RevisionFichier; 
  
IF OBJECT_ID('dbo.Fichier', 'U') IS NOT NULL
  DROP TABLE dbo.Fichier; 
  
IF OBJECT_ID('dbo.AccesDossier', 'U') IS NOT NULL
  DROP TABLE dbo.AccesDossier; 
  
IF OBJECT_ID('dbo.Dossier', 'U') IS NOT NULL
  DROP TABLE dbo.Dossier; 
  
CREATE TABLE [Dossier] (
    Id uniqueidentifier NOT NULL DEFAULT NEWID(),
    Nom varchar(255) NOT NULL,
    IdDossier uniqueidentifier,
    Lien varchar(1024) NOT NULL,
    Statut varchar(60) NOT NULL,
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
    Statut varchar(60) NOT NULL,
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

SET @DossierRacine = NEWID();
INSERT Dossier (Id, Nom, Lien, Statut, DerniereModification, DateCreation) VALUES (@DossierRacine, 'Gérance', '/Gérance', 'actif', getdate(), getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'gerance', 'full', @DossierRacine, getdate());
SET @DernierId = NEWID();
INSERT Dossier (Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation) VALUES (@DernierId, '2021-2022', @DossierRacine, '/Gérance/2021-2022', 'actif', getdate(), getdate());
INSERT Dossier (Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation) VALUES (NEWID(), 'Assemblée générale des actionnaires', @DernierId, '/Gérance/2021-2022/Assemblée générale des actionnaires', 'actif', getdate(), getdate());

SET @DossierRacine = NEWID();
INSERT Dossier (Id, Nom, Lien, Statut, DerniereModification, DateCreation) VALUES (@DossierRacine, 'Finance', '/Finance', 'actif', getdate(), getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'gerance', 'view', @DossierRacine, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'administrateur', 'full', @DossierRacine, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'finance', 'full', @DossierRacine, getdate());
SET @DernierId = NEWID();
INSERT Dossier (Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation) VALUES (@DernierId, '2021-2022', @DossierRacine, '/Finance/2021-2022', 'actif', getdate(), getdate());
INSERT Dossier (Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation) VALUES (NEWID(), 'État des salaires', @DernierId, '/Finance/2021-2022/État des salaires', 'actif', getdate(), getdate());
INSERT Dossier (Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation) VALUES (NEWID(), 'Contrats', @DernierId, '/Finance/2021-2022/Contrats', 'actif', getdate(), getdate());
SET @EtatFinanId = NEWID();
INSERT Dossier (Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation) VALUES (@EtatFinanId, 'État financier', @DernierId, '/Finance/2021-2022/État financier', 'actif', getdate(), getdate());
INSERT Dossier (Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation) VALUES (NEWID(), 'Impayés', @EtatFinanId, '/Finance/2021-2022/État financier/Impayés', 'actif', getdate(), getdate());
INSERT Dossier (Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation) VALUES (NEWID(), 'Rapport d''audit', @DernierId, '/Finance/2021-2022/Rapport d''audit', 'actif', getdate(), getdate());
INSERT Dossier (Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation) VALUES (NEWID(), 'Rapport de session', @DernierId, '/Finance/2021-2022/Rapport de session', 'actif', getdate(), getdate());
INSERT Dossier (Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation) VALUES (NEWID(), 'Comptabilité', @DernierId, '/Finance/2021-2022/Comptabilité', 'actif', getdate(), getdate());

SET @DossierRacine = NEWID();
INSERT Dossier (Id, Nom, Lien, Statut, DerniereModification, DateCreation) VALUES (@DossierRacine, 'Primaire', '/Primaire', 'actif', getdate(), getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'gerance', 'view', @DossierRacine, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'administrateur', 'full', @DossierRacine, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'proviseure', 'full', @DossierRacine, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'primaire', 'full', @DossierRacine, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'informatique', 'full', @DossierRacine, getdate());
SET @DernierId = NEWID();
INSERT Dossier (Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation) VALUES (@DernierId, '2021-2022', @DossierRacine, '/Primaire/2021-2022', 'actif', getdate(), getdate());
INSERT Dossier (Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation) VALUES (NEWID(), 'Photo des classes', @DernierId, '/Primaire/2021-2022/Photo des classes', 'actif', getdate(), getdate());
INSERT Dossier (Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation) VALUES (NEWID(), 'Photo d''identité', @DernierId, '/Primaire/2021-2022/Photo d''identité', 'actif', getdate(), getdate());
INSERT Dossier (Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation) VALUES (NEWID(), 'Diplômes national des brevets', @DernierId, '/Primaire/2021-2022/Diplômes national des brevets', 'actif', getdate(), getdate());
INSERT Dossier (Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation) VALUES (NEWID(), 'Pré rentré', @DernierId, '/Primaire/2021-2022/Pré rentré', 'actif', getdate(), getdate());

SET @DossierRacine = NEWID();
INSERT Dossier (Id, Nom, Lien, Statut, DerniereModification, DateCreation) VALUES (@DossierRacine, 'Secondaire', '/Secondaire', 'actif', getdate(), getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'gerance', 'view', @DossierRacine, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'administrateur', 'full', @DossierRacine, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'proviseure', 'full', @DossierRacine, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'secondaire', 'full', @DossierRacine, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'informatique', 'full', @DossierRacine, getdate());
SET @DernierId = NEWID();
INSERT Dossier (Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation) VALUES (@DernierId, '2021-2022', @DossierRacine, '/Secondaire/2021-2022', 'actif', getdate(), getdate());
INSERT Dossier (Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation) VALUES (NEWID(), 'Photo des classes', @DernierId, '/Secondaire/2021-2022/Photo des classes', 'actif', getdate(), getdate());
INSERT Dossier (Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation) VALUES (NEWID(), 'Photo d''identité', @DernierId, '/Secondaire/2021-2022/Photo d''identité', 'actif', getdate(), getdate());
INSERT Dossier (Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation) VALUES (NEWID(), 'Diplômes national des brevets', @DernierId, '/Secondaire/2021-2022/Diplômes national des brevets', 'actif', getdate(), getdate());
INSERT Dossier (Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation) VALUES (NEWID(), 'Pré rentré', @DernierId, '/Secondaire/2021-2022/Pré rentré', 'actif', getdate(), getdate());

SET @DossierRacine = NEWID();
INSERT Dossier (Id, Nom, Lien, Statut, DerniereModification, DateCreation) VALUES (@DossierRacine, 'Informatique', '/Informatique', 'actif', getdate(), getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'gerance', 'view', @DossierRacine, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'administrateur', 'full', @DossierRacine, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'informatique', 'full', @DossierRacine, getdate());
SET @DernierId = NEWID();
INSERT Dossier (Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation) VALUES (@DernierId, '2021-2022', @DossierRacine, '/Informatique/2021-2022', 'actif', getdate(), getdate());
INSERT Dossier (Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation) VALUES (NEWID(), 'Suivi des matériels', @DernierId, '/Informatique/2021-2022/Suivi des matériels', 'actif', getdate(), getdate());
INSERT Dossier (Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation) VALUES (NEWID(), 'Gestion des consommables', @DernierId, '/Informatique/2021-2022/Gestion des consommables', 'actif', getdate(), getdate());
INSERT Dossier (Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation) VALUES (NEWID(), 'Site web', @DernierId, '/Informatique/2021-2022/Site web', 'actif', getdate(), getdate());
INSERT Dossier (Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation) VALUES (NEWID(), 'Formation', @DernierId, '/Informatique/2021-2022/Formation', 'actif', getdate(), getdate());

SET @DernierId = NEWID();
INSERT Dossier (Id, Nom, Lien, Statut, DerniereModification, DateCreation) VALUES (@DernierId, 'Sécrétariat', '/Sécrétariat', 'actif', getdate(), getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'gerance', 'view', @DernierId, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'administrateur', 'full', @DernierId, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'proviseure', 'full', @DernierId, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'primaire', 'full', @DernierId, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'secondaire', 'full', @DernierId, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'informatique', 'full', @DernierId, getdate());
SET @DernierId = NEWID();
INSERT Dossier (Id, Nom, Lien, Statut, DerniereModification, DateCreation) VALUES (@DernierId, 'Infirmerie', '/Infirmerie', 'actif', getdate(), getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'gerance', 'view', @DernierId, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'administrateur', 'full', @DernierId, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'proviseure', 'full', @DernierId, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'primaire', 'full', @DernierId, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'secondaire', 'full', @DernierId, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'informatique', 'full', @DernierId, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'infirmerie', 'full', @DernierId, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'enseignement', 'view', @DernierId, getdate());
SET @DernierId = NEWID();
INSERT Dossier (Id, Nom, Lien, Statut, DerniereModification, DateCreation) VALUES (@DernierId, 'Partage', '/Partage', 'actif', getdate(), getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'gerance', 'full', @DernierId, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'administrateur', 'full', @DernierId, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'finance', 'full', @DernierId, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'proviseure', 'full', @DernierId, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'primaire', 'full', @DernierId, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'secondaire', 'full', @DernierId, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'informatique', 'full', @DernierId, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'infirmerie', 'full', @DernierId, getdate());
INSERT AccesDossier (Id, Acces, Mode, IdDossier, DateCreation) VALUES (NEWID(), 'enseignement', 'full', @DernierId, getdate());
