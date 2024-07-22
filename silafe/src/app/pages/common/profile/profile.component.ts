import { 
    ChangeDetectionStrategy,
    Component, 
    Input, 
    Output, 
    EventEmitter,
    ViewEncapsulation
} from '@angular/core';
import { FormGroup, FormBuilder, Validators} from '@angular/forms';
import { emailValidator } from '../../../theme/utils/app-validators';
import { StaffUser } from '../../../models/sila.model';
import { ModifyPasswordDialog } from '../../dialog/modify-password.dialog';
import { DialogService, SeverityEnum } from '../../dialog/dialog.service';

@Component({
    selector: 'app-profile',
    templateUrl: './profile.component.html', 
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class ProfileComponent {

    public form: FormGroup;
    private _model: StaffUser;
    get model(): StaffUser {
        return this._model;
    }
    @Input()
    set model(value: StaffUser) {
        if (value) {
            this._model = value;
            this.form.controls["name"].setValue(this._model.name);
            this.form.controls["firstname"].setValue(this._model.firstname);
            this.form.controls["email"].setValue(this._model.email);
            this.form.controls["identifier"].setValue(this._model.identifier);        }
    }
    @Output() onSubmitForm = new EventEmitter<StaffUser>();
    @Output() onChangePassword = new EventEmitter<any>();
    
    constructor(public fb: FormBuilder,
        private _dialogService: DialogService) {
        this.form = this.fb.group({
            'name': [null, Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(255)])],
            'firstname': [null, Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(255)])],
            'email': [null, Validators.compose([Validators.required, emailValidator])],
            'identifier': [null, Validators.compose([Validators.required, Validators.minLength(3), Validators.maxLength(255)])]
        });
    }

    public onSubmit(): void {
        if (this.form.valid) {
            let userName : string = this.form.controls["name"].value,
                userFirstname : string = this.form.controls["firstname"].value,
                userEmail : string = this.form.controls["email"].value,
                userIdentifier : string = this.form.controls["identifier"].value;

            this.onSubmitForm.emit({
                name: userName,
                firstname: userFirstname,
                email: userEmail,
                identifier: userIdentifier
            });
        }
    }

    changePassword() {
        this._dialogService.openModifyPasswordDialog({ title: "Modification de mot de passe" })
            .afterClosed().subscribe(result => {
                if (result) {
                    this.onChangePassword.emit({actualPassword: result.actualPassword, newPassword: result.newPassword})
                }
            });
    }

}