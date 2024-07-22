import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { SharedModule } from '../../shared/shared.module';
import { StaffHomeComponent } from './staff-home.component';
import { PagesComponent } from '../pages.component';
import { AuthorityEnum, AuthRoleGuardService } from '../../services/';

export const routes = [
    { 
        path: 'login', 
        loadChildren: './login/staff-login.module#StaffLoginModule'  
    },
    { 
        path: 'retrieve-password', 
        loadChildren: './retrieve-password/staff-retrieve-password.module#StaffRetrievePasswordModule' 
    },
    {
        path: 'register', 
        loadChildren: './register/staff-register.module#StaffRegisterModule', 
    },
    {
        path: '',
        component: PagesComponent,
        children: [
            {
                path: '',
                component: StaffHomeComponent,
                data: { breadcrumb: 'Accueil', expectedRoles: [ AuthorityEnum.Staff ]  },
                canActivate: [ AuthRoleGuardService ]
            },
            { 
                path: 'students', 
                loadChildren: './students/staff-students.module#StaffStudentsModule', 
                data: { breadcrumb: 'Élèves', expectedRoles: [ AuthorityEnum.Staff ] }, 
                canActivate: [ AuthRoleGuardService ]
            },
            { 
                path: 'parents', 
                loadChildren: './parents/staff-parents.module#StaffParentsModule', 
                data: { breadcrumb: 'Parents', expectedRoles: [ AuthorityEnum.Staff ] }, 
                canActivate: [ AuthRoleGuardService ]
            },
            { 
                path: 'academic-years', 
                loadChildren: './academicYears/staff-academic-years.module#StaffAcademicYearsModule', 
                data: { breadcrumb: 'Années scolaires', expectedRoles: [ AuthorityEnum.Staff ] }, 
                canActivate: [ AuthRoleGuardService ]
            },
            { 
                path: 'users', 
                loadChildren: './users/staff-users.module#StaffUsersModule', 
                data: { breadcrumb: 'Personnels', expectedRoles: [ AuthorityEnum.Staff ] }, 
                canActivate: [ AuthRoleGuardService ] 
            },
            {
                path: 'profile', 
                loadChildren: './profile/staff-profile.module#StaffProfileModule', 
                data: { breadcrumb: 'Mon profil', expectedRoles: [ AuthorityEnum.Staff ] },
                canActivate: [ AuthRoleGuardService ] 
            },
            {
                path: 'imports', 
                loadChildren: './imports/staff-imports.module#StaffImportsModule', 
                data: { breadcrumb: 'Importation', expectedRoles: [ AuthorityEnum.Staff ] },
                canActivate: [ AuthRoleGuardService ] 
            },
            {
                path: 'exports', 
                loadChildren: './exports/staff-exports.module#StaffExportsModule', 
                data: { breadcrumb: 'Exportation', expectedRoles: [ AuthorityEnum.Staff ] },
                canActivate: [ AuthRoleGuardService ] 
            },
            {
                path: 'teachers', 
                loadChildren: './teachers/staff-teachers.module#StaffTeachersModule', 
                data: { breadcrumb: 'Professeurs', expectedRoles: [ AuthorityEnum.Staff ] },
                canActivate: [ AuthRoleGuardService ] 
            },
            {
                path: 'cashings', 
                loadChildren: './cashings/staff-cashings.module#StaffCashingsModule', 
                data: { breadcrumb: 'Encaissements', expectedRoles: [ AuthorityEnum.Staff ] },
                canActivate: [ AuthRoleGuardService ] 
            },
            {
                path: 'sections', 
                loadChildren: './sections/staff-sections.module#StaffSectionsModule', 
                data: { breadcrumb: 'Sections', expectedRoles: [ AuthorityEnum.Staff ] },
                canActivate: [ AuthRoleGuardService ] 
            },
            {
                path: 'levels', 
                loadChildren: './levels/staff-levels.module#StaffLevelsModule', 
                data: { breadcrumb: 'Niveaux', expectedRoles: [ AuthorityEnum.Staff ] },
                canActivate: [ AuthRoleGuardService ] 
            },
            {
                path: 'classes', 
                loadChildren: './classes/staff-classes.module#StaffClassesModule', 
                data: { breadcrumb: 'Classes', expectedRoles: [ AuthorityEnum.Staff ] },
                canActivate: [ AuthRoleGuardService ] 
            },
            {
                path: 'registrationStep', 
                loadChildren: './inscription/staff-registration-step.module#StaffRegistrationStepModule', 
                data: { breadcrumb: 'Enregistrement', expectedRoles: [ AuthorityEnum.Staff ] },
                canActivate: [ AuthRoleGuardService ] 
            },
            {
                path: 'inscriptionStep', 
                loadChildren: './inscription/staff-inscription-step.module#StaffInscriptionStepModule', 
                data: { breadcrumb: 'Inscription', expectedRoles: [ AuthorityEnum.Staff ] },
                canActivate: [ AuthRoleGuardService ] 
            },
            {
                path: 'subscriptionStep', 
                loadChildren: './inscription/staff-subscription-step.module#StaffSubscriptionStepModule', 
                data: { breadcrumb: 'Abonnement', expectedRoles: [ AuthorityEnum.Staff ] },
                canActivate: [ AuthRoleGuardService ] 
            },
            {
                path: 'reportStep', 
                loadChildren: './inscription/staff-report-step.module#StaffReportStepModule', 
                data: { breadcrumb: 'Rapports', expectedRoles: [ AuthorityEnum.Staff ] },
                canActivate: [ AuthRoleGuardService ] 
            },
            {
                path: 'financialHistory', 
                loadChildren: './financialHistory/staff-financialHistory.module#StaffFinancialHistoryModule', 
                data: { breadcrumb: 'Historiques', expectedRoles: [ AuthorityEnum.Staff ] },
                canActivate: [ AuthRoleGuardService ] 
            },
            {
                path: 'massInscription', 
                loadChildren: './massInscription/staff-massInscription.module#StaffMassInscriptionModule', 
                data: { breadcrumb: 'Inscription en masse', expectedRoles: [ AuthorityEnum.Staff ] },
                canActivate: [ AuthRoleGuardService ] 
            },
            {
                path: 'financialState', 
                loadChildren: './financialState/staff-financialState.module#StaffFinancialStateModule', 
                data: { breadcrumb: 'États financiers', expectedRoles: [ AuthorityEnum.Staff ] },
                canActivate: [ AuthRoleGuardService ] 
            },
            {
				path: 'transactions', 
                loadChildren: './transactions/staff-transactions.module#StaffTransactionsModule', 
                data: { breadcrumb: 'Transactions', expectedRoles: [ AuthorityEnum.Staff ] },
                canActivate: [ AuthRoleGuardService ] 
            },
            {
                path: 'costs', 
                loadChildren: './costs/staff-costs.module#StaffCostsModule', 
                data: { breadcrumb: 'Frais', expectedRoles: [ AuthorityEnum.Staff ] },
                canActivate: [ AuthRoleGuardService ] 
            },
            {
                path: 'system', 
                loadChildren: './system/staff-system.module#StaffSystemModule', 
                data: { breadcrumb: 'Système', expectedRoles: [ AuthorityEnum.Staff ] },
                canActivate: [ AuthRoleGuardService ] 
            },
            {
                path: 'reports/student', 
                loadChildren: './reports/student/staff-reports-student.module#StaffReportsStudentModule', 
                data: { breadcrumb: 'Rapports Étudiant', expectedRoles: [ AuthorityEnum.Staff ] },
                canActivate: [ AuthRoleGuardService ] 
            },
            {
                path: 'reports/teacher', 
                loadChildren: './reports/teacher/staff-reports-teacher.module#StaffReportsTeacherModule', 
                data: { breadcrumb: 'Rapports Professeur', expectedRoles: [ AuthorityEnum.Staff ] },
                canActivate: [ AuthRoleGuardService ] 
            },
            {
                path: 'reports/finance', 
                loadChildren: './reports/finance/staff-reports-finance.module#StaffReportsFinanceModule', 
                data: { breadcrumb: 'Rapports Finance', expectedRoles: [ AuthorityEnum.Staff ] },
                canActivate: [ AuthRoleGuardService ] 
            },
            {
				path: 'documents', 
                loadChildren: './documents/staff-documents.module#StaffDocumentsModule', 
                data: { breadcrumb: 'Documents', expectedRoles: [ AuthorityEnum.Staff ] },
                canActivate: [ AuthRoleGuardService ] 
            },
        ]
    }
];

@NgModule({
    imports: [
        CommonModule,
        RouterModule.forChild(routes),
        FormsModule, 
        ReactiveFormsModule,
        SharedModule
    ],
    declarations: [
        StaffHomeComponent
    ]

})
export class StaffModule { }
