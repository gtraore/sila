import { Component } from '@angular/core';
import { AppSettings } from '../../../app.settings';
import { Settings } from '../../../app.settings.model';
import { AuthService } from '../../../services/';
import { StaffService } from '../../../services/staff.service';
import { StaffUser } from '../../../models/sila.model';
import { DialogService, SeverityEnum } from '../../dialog/dialog.service';

@Component({
    templateUrl: './staff-profile.component.html', 
})
export class StaffProfileComponent {

    public settings: Settings;
    public title: string;
    public model: StaffUser;

    constructor(public appSettings: AppSettings, 
        private _authService: AuthService,
        private _staffService: StaffService,
        private _dialogService: DialogService) {
        this.settings = this.appSettings.settings; 
    }

    ngAfterViewInit() {
        this._staffService.getStaff(this._authService.getId()).subscribe((data : any) => {
            this.model = data;
            this.title = this.model.firstname + " " +    this.model.name;
        });
    }

    public onSubmit(event): void {
        this.updateStaff(event.name, event.firstname, event.email, event.identifier);            
    }

    updateStaff(userName: string, userFirstname: string, userEmail: string, userIdentifier: string): void {
        this._staffService.updateStaff(this.model.id, userName, userFirstname, 
            userEmail, this.model.password, userIdentifier, this.model.access, this.model.status)
                .subscribe((data : any) => {
                    if (data && data['message']) {
                        this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: data['message']});

                    } else {
                        this._dialogService.openInfoDialog({severity: SeverityEnum.INFO, 
                            message: 'Modifications enregistrées avec succès.'});
                    }
                });
    }

    changePassword(event) {
        this._staffService.updateStaffPassword(event.actualPassword, event.newPassword)
            .subscribe((data : any) => {
                if (data && data['message']) {
                    this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: data['message']});

                } else {
                    this._dialogService.openInfoDialog({severity: SeverityEnum.INFO, 
                        message: 'Mot de passe modifié avec succès'});
                }
            });
    }
}