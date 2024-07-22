import { Component, Input, Output, EventEmitter, ViewChild, ViewEncapsulation } from '@angular/core';
import { AppSettings } from '../../../app.settings';
import { Settings } from '../../../app.settings.model';
import { StaffService } from '../../../services/staff.service';
import { StaffUser } from '../../../models/sila.model';
import { UiPath } from '../../ui-path';

@Component({
    templateUrl: './staff-users.component.html',
    providers: [ StaffService ],
    encapsulation: ViewEncapsulation.None
})
export class StaffUsersComponent {

    public settings: Settings;
    public title: string;
    public users : Array<StaffUser>;
    public loading: boolean = true;

    constructor(public appSettings: AppSettings, 
        private _staffService: StaffService) {
        this.settings = this.appSettings.settings;
        this.title = "Personnels";
    }

    ngAfterViewInit() {
        this.loadData({index: 0});
    }

    loadData(event: any) {
        if (event.index == 0) {
            this._staffService.getStaffList().subscribe((data : any) => this.users = data).add(() => this.loading = false);
        } else {
            this._staffService.getInactiveStaffList().subscribe((data : any) => this.users = data).add(() => this.loading = false);
        }
    }
}
