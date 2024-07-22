import { Component } from '@angular/core';
import { Router } from '@angular/router';
import { FormGroup, FormBuilder, Validators} from '@angular/forms';
import { emailValidator, mustEqual, passwordValidator } from '../../../theme/utils/app-validators';
import { AppSettings } from '../../../app.settings';
import { Settings } from '../../../app.settings.model';
import { UserAccess } from '../../../models/sila.model';
import { StaffService } from '../../../services/staff.service';
import { DialogService, SeverityEnum } from '../../dialog/dialog.service';

@Component({
    templateUrl: './staff-register.component.html',
    providers: [ StaffService ] 
})
export class StaffRegisterComponent {

    public form: FormGroup;
    public settings: Settings;
    
    public accessList = [
        {code: UserAccess.Manager, name: 'Gérance'},
        {code: UserAccess.Administrator, name: 'Administrateur'},
        {code: UserAccess.Financial, name: 'Finance'},
        {code: UserAccess.Proviseur, name: 'Proviseure'},
        {code: UserAccess.Primary, name: 'Primaire'},
        {code: UserAccess.Secondary, name: 'Secondaire'},
        {code: UserAccess.System, name: 'Informatique'},
        {code: UserAccess.Nursing, name: 'Infirmerie'},
        {code: UserAccess.Teaching, name: 'Enseignement'}
    ];

    constructor(public appSettings: AppSettings, 
        public fb: FormBuilder, 
        public router: Router,
        public _staffService: StaffService, 
        private _dialogService: DialogService) {

        this.settings = this.appSettings.settings; 
        this.form = this.fb.group({
            'name': [null, Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(255)])],
            'firstname': [null, Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(255)])],
            'email': [null, Validators.compose([Validators.required, emailValidator])],
            'password': [null, Validators.compose([Validators.required, passwordValidator])],
            'confirmPassword': [null, Validators.compose([Validators.required, mustEqual('password')])],
            'identifier': [null, Validators.compose([Validators.required, Validators.minLength(3), Validators.maxLength(255)])],
            'access': [null, Validators.compose([Validators.required])]
        });
    }

    ngAfterViewInit() {
        this.settings.loadingSpinner = false; 
    }

    public onSubmit(): void {
        if (this.form.valid) {
            let userName : string = this.form.controls["name"].value,
                userFirstname : string = this.form.controls["firstname"].value,
                userEmail : string = this.form.controls["email"].value,
                userPassword : string = this.form.controls["password"].value,
                userConfirmPassword : string = this.form.controls["confirmPassword"].value,
                userIdentifier : string = this.form.controls["identifier"].value,
                userAccess : string = this.form.controls["access"].value;

            if (userPassword == userConfirmPassword) {
                this.addUser(userName, userFirstname, userEmail, userPassword, userIdentifier, userAccess);            
            }
        }
    }

    addUser(userName: string, userFirstname: string, userEmail: string, userPassword: string, userIdentifier: string, userAccess: string): void {
        this._staffService.addStaff(userName, userFirstname, userEmail, userPassword, userIdentifier, userAccess)
            .subscribe((data : any) => {
                if(data && data['message']) {
                    this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: data['message']});
                } else {
                    this.router.navigate(['/staff/login']);
                }
            });
    }
}