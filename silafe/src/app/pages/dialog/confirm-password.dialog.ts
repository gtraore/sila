import { Component, Inject } from '@angular/core';
import { FormGroup, FormBuilder, Validators } from '@angular/forms';
import { MatDialogRef, MAT_DIALOG_DATA } from '@angular/material';

@Component({
    selector: 'confirm-password-dialog',
    templateUrl: './confirm-password.dialog.html',
})
export class ConfirmPasswordDialog {

    public form: FormGroup;

    constructor(
        @Inject(MAT_DIALOG_DATA) public data: any,
        public dialogRef: MatDialogRef<ConfirmPasswordDialog>,
        private _formBuilder: FormBuilder) {
        this.form = this._formBuilder.group({
            actualPassword: [null, Validators.required]
        });
    }

    onConfirm(): void {
        if (this.form.valid) {
            this.dialogRef.close({
                actualPassword: this.form.get('actualPassword').value
            });
        }
    }

    onClose(): void {
        this.dialogRef.close();
    }

}
