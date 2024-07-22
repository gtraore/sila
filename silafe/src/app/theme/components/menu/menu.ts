import { Menu } from './menu.model';
import { UiPath } from '../../../pages/ui-path';

export const ManagerMenu = [ 
    new Menu (1, 'Fichier', null, null, 'icon-management', null, true, 0),
    new Menu (11, 'Importation', 'imports', null, 'icon-import', null, false, 1),
    new Menu (12, 'Exportation', 'exports', null, 'icon-export', null, false, 1),
    new Menu (13, 'Personnels', 'users', null, 'icon-account', null, false, 1),
    new Menu (2, 'Élèves', null, null, 'icon-student', null, true, 0),
    new Menu (21, 'Enregistrement', 'registrationStep', null, 'icon-clipboard', null, false, 2),
    new Menu (22, 'Inscription', 'inscriptionStep', null, 'icon-open-book', null, false, 2),
    new Menu (23, 'Abonnement', 'subscriptionStep', null, 'icon-price', null, false, 2),
    new Menu (24, 'Rapports', 'reportStep', null, 'icon-report', null, false, 2),
    new Menu (25, 'Inscription en masse', 'massInscription', null, 'icon-target', null, false, 2),
    new Menu (3, 'Parents', 'parents', null, 'icon-online-learning', null, false, 0),
    new Menu (8, 'Documents', 'documents', null, 'icon-books', null, false, 0),
    new Menu (4, 'Finances', null, null, 'icon-finance', null, true, 0),
    new Menu (41, 'Transactions', 'transactions', null, 'icon-money', null, false, 4),
    new Menu (42, 'États financiers', 'financialState', null, 'icon-test', null, false, 4),
    new Menu (43, 'Historiques', 'financialHistory', null, 'icon-student', null, false, 4),
    new Menu (44, 'Encaissements', 'cashings', null, 'icon-price', null, false, 4),
    new Menu (5, 'Pédagogie', null, null, 'icon-school', null, true, 0),
    new Menu (51, 'Classes', 'classes', null, 'icon-open-book', null, false, 5),
    new Menu (52, 'Frais', 'costs', null, 'icon-price', null, false, 5),
    new Menu (53, 'Années scolaire', 'academic-years', null, 'icon-academic-year', null, false, 5),
    new Menu (54, 'Professeurs', 'teachers', null, 'icon-cap', null, false, 5),
    new Menu (55, 'Niveaux', 'levels', null, 'icon-level', null, false, 5),
    new Menu (56, 'Sections', 'sections', null, 'icon-school-1', null, false, 5),
    new Menu (6, 'Système', 'system', null, 'icon-track', null, false, 0),
    new Menu (7, 'Mon profil', 'profile', null, 'icon-account', null, false, 0)
];

export const AdministratorMenu = [ 
    new Menu (1, 'Fichier', null, null, 'icon-management', null, true, 0),
    new Menu (11, 'Importation', 'imports', null, 'icon-import', null, false, 1),
    new Menu (12, 'Exportation', 'exports', null, 'icon-export', null, false, 1),
    new Menu (13, 'Personnels', 'users', null, 'icon-account', null, false, 1),
    new Menu (2, 'Élèves', null, null, 'icon-student', null, true, 0),
    new Menu (21, 'Enregistrement', 'registrationStep', null, 'icon-clipboard', null, false, 2),
    new Menu (22, 'Inscription', 'inscriptionStep', null, 'icon-open-book', null, false, 2),
    new Menu (23, 'Abonnement', 'subscriptionStep', null, 'icon-price', null, false, 2),
    new Menu (24, 'Rapports', 'reportStep', null, 'icon-report', null, false, 2),
    new Menu (25, 'Inscription en masse', 'massInscription', null, 'icon-target', null, false, 2),
    new Menu (3, 'Parents', 'parents', null, 'icon-online-learning', null, false, 0),
    new Menu (8, 'Documents', 'documents', null, 'icon-books', null, false, 0),
    new Menu (4, 'Finances', null, null, 'icon-finance', null, true, 0),
    new Menu (41, 'Transactions', 'transactions', null, 'icon-money', null, false, 4),
    new Menu (42, 'États financiers', 'financialState', null, 'icon-test', null, false, 4),
    new Menu (43, 'Encaissements', 'cashings', null, 'icon-price', null, false, 4),
    new Menu (5, 'Pédagogie', null, null, 'icon-school', null, true, 0),
    new Menu (51, 'Classes', 'classes', null, 'icon-open-book', null, false, 5),
    new Menu (52, 'Frais', 'costs', null, 'icon-price', null, false, 5),
    new Menu (53, 'Années scolaire', 'academic-years', null, 'icon-academic-year', null, false, 5),
    new Menu (54, 'Professeurs', 'teachers', null, 'icon-cap', null, false, 5),
    new Menu (55, 'Niveaux', 'levels', null, 'icon-level', null, false, 5),
    new Menu (56, 'Sections', 'sections', null, 'icon-school-1', null, false, 5),
    new Menu (6, 'Système', 'system', null, 'icon-track', null, false, 0),
    new Menu (7, 'Mon profil', 'profile', null, 'icon-account', null, false, 0)
];

export const FinancialMenu = [ 
    new Menu (1, 'Élèves', null, null, 'icon-student', null, true, 0),
    new Menu (11, 'Enregistrement', 'registrationStep', null, 'icon-clipboard', null, false, 1),
    new Menu (12, 'Abonnement', 'subscriptionStep', null, 'icon-price', null, false, 1),
    new Menu (7, 'Documents', 'documents', null, 'icon-books', null, false, 0),
    new Menu (2, 'Finances', null, null, 'icon-finance', null, true, 0),
    new Menu (21, 'Transactions', 'transactions', null, 'icon-money', null, false, 2),
    new Menu (22, 'États financiers', 'financialState', null, 'icon-test', null, false, 2),
    new Menu (23, 'Historiques', 'financialHistory', null, 'icon-student', null, false, 2),
    new Menu (24, 'Encaissements', 'cashings', null, 'icon-price', null, false, 2),
    new Menu (3, 'Pédagogie', null, null, 'icon-school', null, true, 0),
    new Menu (31, 'Classes', 'classes', null, 'icon-open-book', null, false, 3),
    new Menu (32, 'Frais', 'costs', null, 'icon-price', null, false, 3),
    new Menu (4, 'Professeurs', 'teachers', null, 'icon-cap', null, false, 0),
    new Menu (5, 'Système', 'system', null, 'icon-track', null, false, 0),
    new Menu (6, 'Mon profil', 'profile', null, 'icon-account', null, false, 0)
];

export const ProviseurMenu = [ 
    new Menu (1, 'Élèves', null, null, 'icon-student', null, true, 0),
    new Menu (11, 'Enregistrement', 'registrationStep', null, 'icon-clipboard', null, false, 1),
    new Menu (12, 'Inscription', 'inscriptionStep', null, 'icon-open-book', null, false, 1),
    new Menu (13, 'Abonnement', 'subscriptionStep', null, 'icon-price', null, false, 1),
    new Menu (14, 'Rapports', 'reportStep', null, 'icon-report', null, false, 1),
    new Menu (2, 'Parents', 'parents', null, 'icon-online-learning', null, false, 0),
    new Menu (5, 'Documents', 'documents', null, 'icon-books', null, false, 0),
    new Menu (3, 'Classes', 'classes', null, 'icon-open-book', null, false, 0),
    new Menu (4, 'Mon profil', 'profile', null, 'icon-account', null, false, 0)
];

export const PrimaryMenu = [ 
    new Menu (1, 'Élèves', null, null, 'icon-student', null, true, 0),
    new Menu (11, 'Enregistrement', 'registrationStep', null, 'icon-clipboard', null, false, 1),
    new Menu (12, 'Inscription', 'inscriptionStep', null, 'icon-open-book', null, false, 1),
    new Menu (13, 'Abonnement', 'subscriptionStep', null, 'icon-price', null, false, 1),
    new Menu (14, 'Rapports', 'reportStep', null, 'icon-report', null, false, 1),
    new Menu (2, 'Parents', 'parents', null, 'icon-online-learning', null, false, 0),
    new Menu (4, 'Documents', 'documents', null, 'icon-books', null, false, 0),
    new Menu (3, 'Mon profil', 'profile', null, 'icon-account', null, false, 0)
];

export const SecondaryMenu = [ 
    new Menu (1, 'Élèves', null, null, 'icon-student', null, true, 0),
    new Menu (11, 'Enregistrement', 'registrationStep', null, 'icon-clipboard', null, false, 1),
    new Menu (12, 'Inscription', 'inscriptionStep', null, 'icon-open-book', null, false, 1),
    new Menu (13, 'Abonnement', 'subscriptionStep', null, 'icon-price', null, false, 1),
    new Menu (14, 'Rapports', 'reportStep', null, 'icon-report', null, false, 1),
    new Menu (2, 'Parents', 'parents', null, 'icon-online-learning', null, false, 0),
    new Menu (4, 'Documents', 'documents', null, 'icon-books', null, false, 0),
    new Menu (3, 'Mon profil', 'profile', null, 'icon-account', null, false, 0)
];

export const SystemMenu = [ 
    new Menu (1, 'Fichier', null, null, 'icon-management', null, true, 0),
    new Menu (11, 'Importation', 'imports', null, 'icon-import', null, false, 1),
    new Menu (12, 'Exportation', 'exports', null, 'icon-export', null, false, 1),
    new Menu (13, 'Personnels', 'users', null, 'icon-account', null, false, 1),
    new Menu (2, 'Élèves', null, null, 'icon-student', null, true, 0),
    new Menu (21, 'Enregistrement', 'registrationStep', null, 'icon-clipboard', null, false, 2),
    new Menu (22, 'Inscription', 'inscriptionStep', null, 'icon-open-book', null, false, 2),
    new Menu (23, 'Abonnement', 'subscriptionStep', null, 'icon-price', null, false, 2),
    new Menu (24, 'Rapports', 'reportStep', null, 'icon-report', null, false, 2),
    new Menu (25, 'Inscription en masse', 'massInscription', null, 'icon-target', null, false, 2),
    new Menu (3, 'Parents', 'parents', null, 'icon-online-learning', null, false, 0),
    new Menu (8, 'Documents', 'documents', null, 'icon-books', null, false, 0),
    new Menu (4, 'Finances', null, null, 'icon-finance', null, true, 0),
    new Menu (41, 'Transactions', 'transactions', null, 'icon-money', null, false, 4),
    new Menu (42, 'États financiers', 'financialState', null, 'icon-test', null, false, 4),
    new Menu (43, 'Encaissements', 'cashings', null, 'icon-price', null, false, 4),
    new Menu (5, 'Pédagogie', null, null, 'icon-school', null, true, 0),
    new Menu (51, 'Classes', 'classes', null, 'icon-open-book', null, false, 5),
    new Menu (52, 'Frais', 'costs', null, 'icon-price', null, false, 5),
    new Menu (53, 'Années scolaire', 'academic-years', null, 'icon-academic-year', null, false, 5),
    new Menu (54, 'Professeurs', 'teachers', null, 'icon-cap', null, false, 5),
    new Menu (55, 'Niveaux', 'levels', null, 'icon-level', null, false, 5),
    new Menu (56, 'Sections', 'sections', null, 'icon-school-1', null, false, 5),
    new Menu (6, 'Système', 'system', null, 'icon-track', null, false, 0),
    new Menu (7, 'Mon profil', 'profile', null, 'icon-account', null, false, 0)
];

export const NursingMenu = [ 
    new Menu (1, 'Élèves', 'registrationStep', null, 'icon-student', null, false, 0),
    new Menu (2, 'Parents', 'parents', null, 'icon-online-learning', null, false, 0),
    new Menu (4, 'Documents', 'documents', null, 'icon-books', null, false, 0),
    new Menu (3, 'Mon profil', 'profile', null, 'icon-account', null, false, 0)
];

export const TeachingMenu = [ 
    new Menu (1, 'Élèves', 'registrationStep', null, 'icon-student', null, false, 0),
    new Menu (2, 'Parents', 'parents', null, 'icon-online-learning', null, false, 0),
    new Menu (4, 'Documents', 'documents', null, 'icon-books', null, false, 0),
    new Menu (3, 'Mon profil', 'profile', null, 'icon-account', null, false, 0)
];