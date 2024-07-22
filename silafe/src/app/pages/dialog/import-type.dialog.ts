import { Component, Inject } from '@angular/core';
import { MatDialogRef, MAT_DIALOG_DATA } from '@angular/material';
import { FormGroup, FormBuilder, Validators } from '@angular/forms';
import { Student, ImportType } from '../../models/sila.model';
import { StaffService } from '../../services/staff.service';

@Component({
    templateUrl: './import-type.dialog.html',
})
export class ImportTypeDialog {

    public form: FormGroup;
    public fileMissing: boolean;
    public students: Array<Student>;
    public title: string;
    public studentId: string;
    
    public typeList = [
        {code: ImportType.Student, name: 'Élève'},
        {code: ImportType.Class, name: 'Classe'},
        {code: ImportType.Teacher, name: 'Professeur'}
    ];

    constructor(
        public dialogRef: MatDialogRef<ImportTypeDialog>,
        @Inject(MAT_DIALOG_DATA) public data: any, 
        private _formBuilder: FormBuilder, 
        private _staffService: StaffService) {

        this.title = data.title;

        this.students = data.students;
        this.form = this._formBuilder.group({
            'type': [null, Validators.required],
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
            this.data.type = this.form.controls['type'].value;
            this.dialogRef.close(this.data);
        }
    }

}