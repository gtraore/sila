import { Component } from '@angular/core';
import { Router } from '@angular/router';
import { AppSettings } from '../../../app.settings';
import { Settings } from '../../../app.settings.model';
import { AuthService, AuthorityEnum } from '../../../services/';
import { DialogService, SeverityEnum } from '../../dialog/dialog.service';
import { UiPath } from '../../ui-path';

@Component({
    templateUrl: './staff-login.component.html',
})
export class StaffLoginComponent {

    public settings: Settings;
    public loading: boolean;

    constructor(public appSettings: AppSettings, 
        public router: Router,
        private _authService: AuthService, 
        private _dialogService: DialogService) {

    }

    public onSubmit(event): void {
        this.loading = true;            
        this._authService.login(event.identifier, event.password, event.token, AuthorityEnum.Staff).subscribe((data:any) => {
            if (data && data['message']) {
                this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: data['message']});
            } else {
                this.router.navigate([UiPath.staff.root]);
            }
        })
        .add(() => {
            this.loading = false;
        });
    }
}