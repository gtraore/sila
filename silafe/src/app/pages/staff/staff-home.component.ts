import { Component } from '@angular/core';
import { Router } from '@angular/router';
import { AppSettings } from '../../app.settings';
import { Settings } from '../../app.settings.model';
import { AuthService } from '../../services/';
import { UiPath } from '../ui-path';

@Component({
    templateUrl:'./staff-home.component.html'
})
export class StaffHomeComponent {

    public settings: Settings;
    public title: string;

    constructor(public appSettings: AppSettings, 
        public router: Router,
        public authService: AuthService) {
        this.settings = this.appSettings.settings;
        this.title = "Accueil";
    }

    ngAfterViewInit(){
        this.settings.loadingSpinner = false;
    }
    
    Inscription(){
        this.router.navigate([UiPath.staff.inscription.registrationStep]);
    }
    
    Transactions(){
        this.router.navigate([UiPath.staff.transactions]);
    }
    
    FinancialState(){
        this.router.navigate([UiPath.staff.financialState]);
    }

    StaffProfile(){
        this.router.navigate([UiPath.staff.profile]);
    }

    Students(){
        this.router.navigate([UiPath.staff.students.list]);
    }

    Parents(){
        this.router.navigate([UiPath.staff.parents.list]);
    }
}
