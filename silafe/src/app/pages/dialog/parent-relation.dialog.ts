import { Component, Inject } from '@angular/core';
import { MatDialogRef, MAT_DIALOG_DATA } from '@angular/material';
import { FormGroup, FormBuilder, Validators } from '@angular/forms';
import { Parent, Student, ParentRelationType, GetDisplayNameOfParentRelationType } from '../../models/sila.model';
import { StaffService } from '../../services/staff.service';
import { startWith } from 'rxjs/operators/startWith';
import { tap } from 'rxjs/operators/tap';

@Component({
    templateUrl: './parent-relation.dialog.html',
    styleUrls: ['./parent-relation.dialog.scss']
})
export class ParentRelationDialog {

    public form: FormGroup;
    public parents: Array<Parent>;
    public students: Array<Student>;
    public studentsList: Array<Student>;
    public title: string;
    public parentId: string;
    public studentId: string;
    public isParent: boolean;
    public parentSelected: boolean;
    
    public typeList = [
        {code: ParentRelationType.Father, name: 'Père'},
        {code: ParentRelationType.Mother, name: 'Mère'},
        {code: ParentRelationType.Tutor, name: 'Tuteur'}
    ];

    constructor(
        public dialogRef: MatDialogRef<ParentRelationDialog>,
        @Inject(MAT_DIALOG_DATA) public data: any, 
        private _formBuilder: FormBuilder, 
        private _staffService: StaffService) {

        this.title = data.title;

        if(data.parentId){
            this.isParent = true;
            this.students = data.students;
            this.form = this._formBuilder.group({
                'studentId': [null, Validators.required],
                'type': [null, Validators.required],
                'name': null,
                'firstNames': null,
                'matricule': null
            });
        }
        else if(data.studentId){
            this.isParent = false;
            this.parents = data.parents;
            this.form = this._formBuilder.group({
                'parentId': [null, Validators.required],
                'type': [null, Validators.required],
                'name': null,
                'firstNames': null,
                'occupation': null
            });
                    
            this.form.get('parentId').valueChanges.pipe(
                startWith(null),
                tap(parentId => {
                    if (!parentId || parentId == -1) {
                        return;
                    }else{
                        console.log(parentId);
                        this._staffService.getRelationForParent(parentId)
                            .subscribe((data : any) => {
                                this.studentsList = data;
                                this.parentSelected = true;
                            });
                    }
                })).subscribe();
        }
    }

    onClose(): void {
        this.dialogRef.close();
    }

    public onConfirm(): void {
        if (this.form.valid) {
            if(this.form.controls['studentId']){
                this._staffService.getStudent(this.form.controls['studentId'].value)
                .subscribe((data : any) => {
                    this.form.controls['name'].setValue(data.name);
                    this.form.controls['firstNames'].setValue(data.firstNames);
                    this.form.controls['matricule'].setValue(data.matricule);
                    this.dialogRef.close(this.form.value);
                });
            }
            else if(this.form.controls['parentId']){
                this._staffService.getParent(this.form.controls['parentId'].value)
                .subscribe((data : any) => {
                    this.form.controls['name'].setValue(data.name);
                    this.form.controls['firstNames'].setValue(data.firstNames);
                    this.form.controls['occupation'].setValue(data.occupation);
                    this.dialogRef.close(this.form.value);
                });
            }
        }
    }

    public toRelationTypeName(relationType) {
        return GetDisplayNameOfParentRelationType(relationType);
    }
}