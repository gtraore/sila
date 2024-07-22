import { Component, Inject } from '@angular/core';
import { MatDialogRef, MAT_DIALOG_DATA } from '@angular/material';
import { FormGroup, FormBuilder, Validators } from '@angular/forms';
import { Student } from '../../models/sila.model';
import { StaffService } from '../../services/staff.service';

@Component({
    templateUrl: './mass-inscription.dialog.html',
})
export class MassInscriptionDialog {

    public form: FormGroup;
    public fileMissing: boolean;
    public students: Array<Student>;
    public title: string;
    public studentId: string;

    constructor(
        public dialogRef: MatDialogRef<MassInscriptionDialog>,
        @Inject(MAT_DIALOG_DATA) public data: any, 
        private _formBuilder: FormBuilder, 
        private _staffService: StaffService) {

        this.title = data.title;

        this.form = this._formBuilder.group({
            //'file': [null, Validators.required],
        });
    }

    onFileChange(event) {
        this.data.file = event.target.files[0];
        this.fileMissing = false;
    }

    onClose(): void {
        this.dialogRef.close();
    }

    public onConfirm(): void {
        if (!this.data.file) {
            this.fileMissing = true;
            return;
        }
        if (this.form.valid) {
            this.dialogRef.close(this.data);
        }
    }

}