import { Component } from '@angular/core';
import { Router } from '@angular/router';
import { AppSettings } from '../../app.settings';
import { Settings } from '../../app.settings.model';
import { AuthService } from '../../services/';
import { UiPath } from '../ui-path';

@Component({
    templateUrl: './home.component.html'
})
export class HomeComponent {

    constructor(public appSettings: AppSettings, 
        public router: Router,
        private _authService: AuthService) {
    }

    ngOnInit() {
        if (this._authService.userSignedIn()) {
            if (this._authService.isUserTypeStaff()) {
                this.router.navigate([UiPath.staff.root]);
            } 
            else {
                this.router.navigate([UiPath.staff.login]);
            }
        } else {
            this.router.navigate([UiPath.staff.login]);
        }
    }
    
}
