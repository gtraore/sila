import { Component } from '@angular/core';
import { AppSettings } from '../../../app.settings';
import { Settings } from '../../../app.settings.model';
import { StaffService } from '../../../services/staff.service';
import { DialogService, SeverityEnum } from '../../dialog/dialog.service';
import { UiPath } from '../../ui-path';

@Component({
    templateUrl: './staff-retrieve-password.component.html',
    providers: [ StaffService ] 
})
export class StaffRetrievePasswordComponent {

    public settings: Settings;

    constructor(public appSettings: AppSettings, 
        private _staffService: StaffService, 
        private _dialogService: DialogService) {

        this.settings = this.appSettings.settings; 
    }

    public onSubmit(event): void {
        this._staffService.retrievePassword(event.identifier, event.email).subscribe((data:any) => {
            if (data && data['message']) {
                this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: data['message']});
            } else {
                this._dialogService.openInfoDialog({
                    severity: SeverityEnum.INFO,
                    message: "Un e-mail ou SMS vous a été envoyé avec votre nouveau mot de passe." 
                });
            }
        });
    }
}