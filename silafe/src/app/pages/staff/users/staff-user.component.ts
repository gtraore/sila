import { Component, OnInit, ViewChild } from '@angular/core';
import { ActivatedRoute, Router } from '@angular/router';
import { AppSettings } from '../../../app.settings';
import { Settings } from '../../../app.settings.model';
import { StaffService } from '../../../services/staff.service';
import { StaffUser } from '../../../models/sila.model';
import { DialogService, SeverityEnum } from '../../dialog/dialog.service';
import { UiPath } from '../../ui-path';

@Component({
    templateUrl: './staff-user.component.html',
    providers: [ StaffService ] 
})
export class StaffUserComponent implements OnInit {

    public settings: Settings;
    public title: string;
    public isCreation: boolean;
    public model: StaffUser;

    constructor(
        public appSettings: AppSettings, 
        private _router: Router,
        private _route: ActivatedRoute, 
        private _staffService: StaffService,
        private _dialogService: DialogService) {
        this.settings = this.appSettings.settings; 
    }

    ngOnInit() {
        this._route.params.subscribe(params => {
            let userId = params['id'];
            this.isCreation = !userId;

            if(!this.isCreation) {
                this._staffService.getStaff(userId)
                    .subscribe((data : any) => {
                        this.model = data;
                        this.title = this.model.firstname + " " + this.model.name;
                    });
            }
            else{
                this.title = "Nouveau personnel";
            }
        });
    }

    public onSubmit(event): void {
        if (this.isCreation) {
            this.addUser(event.name, event.firstname, event.email, event.password, event.identifier, event.access);
        } else {
            this.updateUser(event.name, event.firstname, event.email, event.identifier, event.access, event.status); 
        }
    }

    addUser(userName: string, userFirstname: string, userEmail: string, userPassword: string, userIdentifier: string, userAccess: string): void {
        this._staffService.addStaff(userName, userFirstname, userEmail, userPassword, userIdentifier, userAccess)
            .subscribe((data : any) => this._onAfterUpdate(data));
    }

    updateUser(userName: string, userFirstname: string, userEmail: string, userIdentifier: string, userAccess: string, userStatus: string): void {
        this._staffService.updateStaff(this.model.id, userName, userFirstname, 
            userEmail, this.model.password, userIdentifier, userAccess, userStatus)
            .subscribe((data : any) => this._onAfterUpdate(data));
    }

    private _onAfterUpdate(data: any) {
        if(data && data['message']) {
            this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: data['message']});
        } else {
            this.model = data;
            this._dialogService.openInfoDialog({severity: SeverityEnum.INFO, message: 'Modifications enregistrées avec succès'});
            this._router.navigate([UiPath.staff.users.list]);
        }
    }
}