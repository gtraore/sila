import { Component, Inject, ViewChild } from '@angular/core';
import { MatDialogRef, MAT_DIALOG_DATA, MatOption } from '@angular/material';
import { FormGroup, FormBuilder, Validators, FormControl } from '@angular/forms';
import { Student } from '../../models/sila.model';
import { StaffService } from '../../services/staff.service';

@Component({
    templateUrl: './export-student.dialog.html',
})
export class ExportStudentDialog {

    public form: FormGroup;
    public students: Array<Student>;
    public title: string;
    public studentId: string;

    studentOptionsFilters = [
        {
            key: 'matricule', value: 'Matricule',
        },
        {
            key: 'sectionName', value: 'Section',
        },
        {
            key: 'levelName', value: 'Niveau',
        },
        {
            key: 'actualClassName', value: 'Classe',
        },
        {
            key: 'name', value: 'Nom',
        },
        {
            key: 'firstNames', value: 'Prénoms',
        },
        {
            key: 'sex', value: 'Sexe',
        },
        {
            key: 'birthDate', value: 'Date de naissance',
        },
        {
            key: 'birthCountry', value: 'Pays de naissance',
        },
        {
            key: 'birthPlace', value: 'Lieu de naissance',
        },
        {
            key: 'nationality', value: 'Nationalité',
        },
        {
            key: 'contactName', value: 'Nom du contact d\'urgence',
        },
        {
            key: 'contactTel', value: 'Tel du contact d\'urgence',
        },
        {
            key: 'status', value: 'Statut',
        },
        {
            key: 'parentsTel', value: 'Tel des parents',
        }
      ];
      @ViewChild('allSelected') private allSelected: MatOption;

    constructor(
        public dialogRef: MatDialogRef<ExportStudentDialog>,
        @Inject(MAT_DIALOG_DATA) public data: any, 
        private _formBuilder: FormBuilder, 
        private _staffService: StaffService) {

        this.title = data.title;

        this.students = data.students;
        this.form = this._formBuilder.group({
            'studentOptions': [null, Validators.required],
        });
    }


    ngOnInit() {
        this.form = this._formBuilder.group({
            studentOptions: new FormControl('')
        });
    }
    
    tosslePerOneStudentOptions(all){ 
       if (this.allSelected.selected) {  
            this.allSelected.deselect();
            return false;
        }
      if(this.form.controls.studentOptions.value.length==this.studentOptionsFilters.length)
            this.allSelected.select();
    
    }
    
    toggleAllStudentOptionsSelection(){
      if (this.allSelected.selected) {
        this.form.controls.studentOptions
          .patchValue([...this.studentOptionsFilters.map(item => item.key), 0]);
      } else {
        this.form.controls.studentOptions.patchValue([]);
      }
    }

    onClose(): void {
        this.dialogRef.close();
    }

    public onConfirm(): void {
        if (this.form.valid && this.form.controls['studentOptions'].value) {
            this.data.studentOptions = this.form.controls['studentOptions'].value;
            this.dialogRef.close(this.data);
        }
    }

}