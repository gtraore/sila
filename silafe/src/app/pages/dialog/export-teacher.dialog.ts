import { Component, Inject, ViewChild } from '@angular/core';
import { MatDialogRef, MAT_DIALOG_DATA, MatOption } from '@angular/material';
import { FormGroup, FormBuilder, Validators, FormControl } from '@angular/forms';
import { Teacher } from '../../models/sila.model';
import { StaffService } from '../../services/staff.service';

@Component({
    templateUrl: './export-teacher.dialog.html',
})
export class ExportTeacherDialog {

    public form: FormGroup;
    public teachers: Array<Teacher>;
    public title: string;
    public teacherId: string;

    teacherOptionsFilters = [
        {
            key: 'name', value: 'Nom',
        },
        {
            key: 'firstNames', value: 'Prénoms',
        },
        {
            key: 'mobility', value: 'Mobilité',
        },
        {
            key: 'discipline', value: 'Discipline',
        },
        {
            key: 'status', value: 'Statut',
        }
      ];
      @ViewChild('allSelected') private allSelected: MatOption;

    constructor(
        public dialogRef: MatDialogRef<ExportTeacherDialog>,
        @Inject(MAT_DIALOG_DATA) public data: any, 
        private _formBuilder: FormBuilder, 
        private _staffService: StaffService) {

        this.title = data.title;

        this.teachers = data.teachers;
        this.form = this._formBuilder.group({
            'teacherOptions': [null, Validators.required],
        });
    }


    ngOnInit() {
        this.form = this._formBuilder.group({
            teacherOptions: new FormControl('')
        });
    }
    
    tosslePerOneTeacherOptions(all){ 
       if (this.allSelected.selected) {  
            this.allSelected.deselect();
            return false;
        }
      if(this.form.controls.teacherOptions.value.length==this.teacherOptionsFilters.length)
            this.allSelected.select();
    
    }
    
    toggleAllTeacherOptionsSelection(){
      if (this.allSelected.selected) {
        this.form.controls.teacherOptions
          .patchValue([...this.teacherOptionsFilters.map(item => item.key), 0]);
      } else {
        this.form.controls.teacherOptions.patchValue([]);
      }
    }

    onClose(): void {
        this.dialogRef.close();
    }

    public onConfirm(): void {
        if (this.form.valid && this.form.controls['teacherOptions'].value) {
            this.data.teacherOptions = this.form.controls['teacherOptions'].value;
            this.dialogRef.close(this.data);
        }
    }

}