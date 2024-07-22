import { Component, OnInit, Inject} from '@angular/core';
import { MatDialogRef, MAT_DIALOG_DATA } from '@angular/material';


@Component({
  templateUrl: './dialog-eleve.component.html',
})
export class DialogEleveComponent {

 public PdfType:string;

  constructor(
    public dialogRef: MatDialogRef<DialogEleveComponent>,
    @Inject(MAT_DIALOG_DATA) public data: any) { }

  ngOnInit() {
  }

  onClose(): void {
    this.dialogRef.close();
  }

  PrintDoc(){
    this.dialogRef.close(this.PdfType);
  }
}
