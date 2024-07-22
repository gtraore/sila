import { Component, Inject } from '@angular/core';
import { MatDialogRef, MAT_DIALOG_DATA } from '@angular/material';

@Component({
    selector: 'similarity-dialog',
    templateUrl: 'similarity.dialog.html',
})
export class SimilarityDialog {

    constructor(
        public dialogRef: MatDialogRef<SimilarityDialog>,
        @Inject(MAT_DIALOG_DATA) public data: any) { 
    }

    onClose(): void {
        this.dialogRef.close();
    }

}