import { 
    ChangeDetectionStrategy,
    Component, 
    Input, 
    Output, 
    EventEmitter,
    ViewEncapsulation } 
from '@angular/core';
import { FormGroup, FormBuilder, Validators} from '@angular/forms';
import { StaffUser, UserAccess } from '../../../models/sila.model';
import { emailValidator } from '../../../theme/utils/app-validators';
import { UiPath } from '../../ui-path';

@Component({
    selector: 'app-user',
    templateUrl: './user.component.html',
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class UserComponent {

    public form: FormGroup;
    private _model: StaffUser;
    get model(): StaffUser {
        return this._model;
    }
    @Input()
    set model(value: StaffUser) {
        if (value) {
            this._model = value;
            if (this._model.status == 'actif') {
                this.form.controls['status'].setValue(true);
            } else if (this._model.status == 'inactif') {
                this.form.controls['status'].setValue(false);
            }
            this.form.controls["name"].setValue(this._model.name);
            this.form.controls["firstname"].setValue(this._model.firstname);
            this.form.controls["email"].setValue(this._model.email);
            this.form.controls["identifier"].setValue(this._model.identifier);
            this.form.controls["access"].setValue(this._model.access);
        }
    }

    @Output() onSubmitForm = new EventEmitter<StaffUser>();
    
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

    constructor(public fb: FormBuilder) {
        this.form = this.fb.group({
            'status': [null],
            'name': [null, Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(255)])],
            'firstname': [null, Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(255)])],
            'email': [null, Validators.compose([Validators.required, emailValidator])],
            'identifier': [null, Validators.compose([Validators.required, Validators.minLength(3), Validators.maxLength(255)])],
            'access': [null, Validators.compose([Validators.required])]
        });
    }

    public onSubmit():void {
        if (this.form.valid) {
            let userName: string = this.form.controls["name"].value,
                userFirstname: string = this.form.controls["firstname"].value,
                userEmail: string = this.form.controls["email"].value,
                userPassword: string = "aDeterminer",
                userIdentifier: string = this.form.controls["identifier"].value,
                userAccess: string = this.form.controls["access"].value;
                let userStatus : string = !this.isCreation() ? (this.form.controls['status'].value ? 'actif' : 'inactif') : null;

            this.onSubmitForm.emit({
                name: userName,
                firstname: userFirstname,
                email: userEmail,
                password: userPassword,
                identifier: userIdentifier,
                access: userAccess,
                status: userStatus
            });
        }
    }

    public isCreation(): boolean {
        return !this._model || !this._model.id;
    }

}