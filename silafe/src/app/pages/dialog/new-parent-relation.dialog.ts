import { Component, Inject } from '@angular/core';
import { MatDialogRef, MAT_DIALOG_DATA } from '@angular/material';
import { FormGroup, FormBuilder, Validators } from '@angular/forms';
import { ParentRelationType } from '../../models/sila.model';
import { ReferenceDataService } from '../../services/reference-data.service';
import { emailValidator } from '../../theme/utils/app-validators';

@Component({
    templateUrl: './new-parent-relation.dialog.html',
})
export class NewParentRelationDialog {

    public form: FormGroup;
    public title: string;
    public countriesList = [];
    
    public typeList = [
        {code: ParentRelationType.Father, name: 'Père'},
        {code: ParentRelationType.Mother, name: 'Mère'},
        {code: ParentRelationType.Tutor, name: 'Tuteur'}
    ];

    constructor(
        public dialogRef: MatDialogRef<NewParentRelationDialog>,
        @Inject(MAT_DIALOG_DATA) public data: any, 
        private _formBuilder: FormBuilder, 
        private _referenceDataService: ReferenceDataService) {

        this.title = data.title;

        this.form = this._formBuilder.group({
            'name': [null, Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(255)])],
            'firstNames': [null, Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(255)])],
            'nationality': [null, Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(255)])],
            'occupation': [null, Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(255)])],
            'type': [null, Validators.required],
            'address': [null],
            'mobilePhone': [null, Validators.compose([Validators.pattern("^[0-9]{11}$")])],
            'homePhone': [null, Validators.compose([Validators.pattern("^[0-9]{11}$")])],
            'email': [null, Validators.compose([emailValidator])]
        });
    }

    ngOnInit() {
        this._referenceDataService.fetchCountriesList(data => this.countriesList = data);
    }

    onClose(): void {
        this.dialogRef.close();
    }

    public onConfirm(): void {
        if (this.form.valid) {
            this.dialogRef.close(this.form.value);
        }
    }

}