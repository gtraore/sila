import { BrowserModule } from '@angular/platform-browser';
import { HttpClientModule } from '@angular/common/http';
import { NgModule, ErrorHandler, LOCALE_ID } from '@angular/core';
import { BrowserAnimationsModule } from '@angular/platform-browser/animations';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { OverlayContainer } from '@angular/cdk/overlay';
import { CustomOverlayContainer } from './theme/utils/custom-overlay-container';
import { DatePipe } from '@angular/common'

import { AgmCoreModule } from '@agm/core';
import { StoreModule } from '@ngrx/store';
import { PERFECT_SCROLLBAR_CONFIG } from 'ngx-perfect-scrollbar';
import { PerfectScrollbarConfigInterface } from 'ngx-perfect-scrollbar';
const DEFAULT_PERFECT_SCROLLBAR_CONFIG: PerfectScrollbarConfigInterface = {
    wheelPropagation: true,
    suppressScrollX: true
};

import { SharedModule } from './shared/shared.module';
import { routing } from './app.routing';

import { AppSettings } from './app.settings';
import { AppComponent } from './app.component';
import { loadingReducer } from './store/reducers';
import { NotFoundComponent } from './pages/errors/not-found/not-found.component';
import { ErrorComponent } from './pages/errors/error/error.component';

import { APP_CONFIG, APP_DI_CONFIG } from './app.config';
import { BaseService } from './services/';
import { GlobalErrorsHandler } from './handlers/';
import { UserIdleModule } from 'angular-user-idle';
import { 
    DialogService,
    InfoDialog,
    ConfirmDialog,
    ConfirmPasswordDialog,
    SimilarityDialog,
    SingleInputTextDialog,
    ModifyPasswordDialog,
    ParentRelationDialog,
    NewParentRelationDialog,
    ScolarityDialog,
    ImportTypeDialog,
    MassInscriptionDialog,	  
    ExportStudentDialog,
    ExportParentDialog,
    ExportClasseDialog,
    ExportTeacherDialog,
    ExportFinanceDialog,
    ExportCashingDialog,
    FactureDialog,
    RecuDialog
} from './pages/dialog';

import { registerLocaleData } from '@angular/common';
import localeFr from '@angular/common/locales/fr';
import { DialogEleveComponent } from './pages/dialog/dialog-eleve.component';
import { HttpClient } from '@angular/common/http';
registerLocaleData(localeFr, 'fr');

@NgModule({
    imports: [
        BrowserModule,
        HttpClientModule,
        BrowserAnimationsModule,
        FormsModule,
        ReactiveFormsModule,
        AgmCoreModule.forRoot({
            apiKey: 'AIzaSyBNcjxo_35qnEG17dQvvftWa68eZWepYE0'
        }),  
        SharedModule,
        UserIdleModule.forRoot({idle: 600, timeout: 1, ping: 120}),
        routing,
        StoreModule.forRoot({ load: loadingReducer })
    ],
    declarations: [
        AppComponent,
        NotFoundComponent,
        ErrorComponent,
        InfoDialog,
        SingleInputTextDialog,
        ConfirmDialog,
        ConfirmPasswordDialog,
        SimilarityDialog,
        ModifyPasswordDialog,
        ParentRelationDialog,
        NewParentRelationDialog,
        ScolarityDialog,
        ImportTypeDialog,
        MassInscriptionDialog,
        ExportStudentDialog,
        ExportParentDialog,
        ExportClasseDialog,
        ExportTeacherDialog,
        ExportFinanceDialog,
        ExportCashingDialog,
        FactureDialog,
        RecuDialog,
        DialogEleveComponent
    ],
    entryComponents: [
        InfoDialog,
        SingleInputTextDialog,
        ConfirmDialog,
        ConfirmPasswordDialog,
        SimilarityDialog,
        ModifyPasswordDialog,
        ParentRelationDialog,
        NewParentRelationDialog,
        ScolarityDialog,
        ImportTypeDialog,
        MassInscriptionDialog,
        ExportStudentDialog,
        ExportParentDialog,
        ExportClasseDialog,
        ExportTeacherDialog,
        ExportFinanceDialog,
        ExportCashingDialog,
        FactureDialog,
        RecuDialog,
        DialogEleveComponent
    ],
    providers: [
        AppSettings,
        BaseService,
        DialogService,
        DatePipe,
        { provide: LOCALE_ID, useValue: 'fr-FR' },
        { provide: PERFECT_SCROLLBAR_CONFIG, useValue: DEFAULT_PERFECT_SCROLLBAR_CONFIG },
        { provide: OverlayContainer, useClass: CustomOverlayContainer },
        { provide: APP_CONFIG, useValue: APP_DI_CONFIG },
        { provide: ErrorHandler, useClass: GlobalErrorsHandler },
    ],
    bootstrap: [
        AppComponent
    ]
})
export class AppModule { }
