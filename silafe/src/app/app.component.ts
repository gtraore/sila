import { Component } from '@angular/core';
import { ActivatedRoute, Router } from '@angular/router';
import { AppSettings } from './app.settings';
import { Settings } from './app.settings.model';
import { UiPath } from './pages/ui-path';
import { AuthService } from './services/auth.service';
import { AuthorityEnum } from './services/auth.model';

@Component({
    selector: 'app-root',
    templateUrl: 'app.component.html',
    styles: []
})
export class AppComponent {
    
    public title = 'Sila';
    public settings: Settings;

    constructor(
        public appSettings: AppSettings, 
        public route: ActivatedRoute, 
        public router: Router, 
        private _authService: AuthService) {
        this.settings = this.appSettings.settings;
    } 

    ngOnInit() {
        if(!this._authService.userSignedIn()){
            this.router.navigate([UiPath.staff.login]);
        }
        else{
            this.route.queryParams.subscribe(params => {
                if (params['startPage']) {
                    if(params['startPage'] == "staffLogin") {
                        this.router.navigate([UiPath.staff.login]);
                    
                    } 
                }
            });
        }
    }
}
