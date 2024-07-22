import { Component } from '@angular/core';
import { MatDialogRef } from '@angular/material';
import { FormGroup, FormBuilder, Validators } from '@angular/forms';
import { Section, Level } from '../../models/sila.model';
import { StaffService } from '../../services/staff.service';


@Component({
    templateUrl: './scolarity.dialog.html',
})
export class ScolarityDialog {

    public form: FormGroup;
    public title: string;
    public sectionList: Array<Section>;
    public levelList: Array<Level>;
    
    constructor(
        public dialogRef: MatDialogRef<ScolarityDialog>,
        private _formBuilder: FormBuilder, 
        private _staffService: StaffService) {
        this.title = "Ajout de scolarité";
        this.form = this._formBuilder.group({
            'schoolName': [null, Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(255)])],
            'startYear': [null, Validators.compose([Validators.required, Validators.pattern("^[0-9]{4}$")])],
            'endYear': [null, Validators.compose([Validators.required, Validators.pattern("^[0-9]{4}$")])],
            'section': [null, Validators.required],
            'level': [null, Validators.required]
        });

        this._staffService.getSections()
        .subscribe((data : any) => {
            this.sectionList = data;                    
        });
    }

    public onSectionSelected() : void {
        if(this.form.controls['section'].value){
            this._staffService.getLevelsBySection(this.form.controls['section'].value)
            .subscribe((data : any) => {
                this.levelList = data;
                this.form.controls['level'].setValue(null);                      
            });
        }
    }

    onClose(): void {
        this.dialogRef.close();
    }

    public onConfirm(): void {
        if (this.form.valid) {
            this.sectionList.forEach(section => {
                if(this.form.controls['section'].value == section.id){
                    this.form.controls['section'].setValue(section.name);
                }
            });
            this.dialogRef.close(this.form.value);
        }
    }

}