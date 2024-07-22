import { 
    ChangeDetectionStrategy,
    Component, 
    OnInit,
    ViewEncapsulation,
    ViewChild,
    ElementRef,
    ChangeDetectorRef
} from '@angular/core';
import { ActivatedRoute, Router } from '@angular/router';
import { FormGroup, FormBuilder, Validators} from '@angular/forms';
import { AppSettings } from '../../../app.settings';
import { Settings } from '../../../app.settings.model';
import { StaffService } from '../../../services/staff.service';
import { File, FileRevision } from '../../../models/sila.model';
import { DialogService, SeverityEnum } from '../../dialog/dialog.service';
import * as fileSaver from 'file-saver';
import { UiPath } from '../../ui-path';

@Component({
    templateUrl: './staff-file.component.html',
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffFileComponent implements OnInit {

    @ViewChild('fileSelector') fileSelectorElement: ElementRef;
    public form: FormGroup;
    public settings: Settings;
    public title: string;
    public isCreation: boolean;
    public isMultipleVersions: boolean;
    public revisions: Array<FileRevision>;
    private file_data:any;
    private _model: File;

    constructor(public appSettings: AppSettings, 
        public fb: FormBuilder, 
        protected _cd: ChangeDetectorRef,
        private _staffService: StaffService,
        private _router: Router,
        private _route: ActivatedRoute, 
        private _dialogService: DialogService) {
        this.settings = this.appSettings.settings; 
        this.form = this.fb.group({
            'name': [null, Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(255)])],
            'description': [null]
        });
    }

    ngOnInit() {
        this._route.params.subscribe(params => {
            let id = params['id'];
            this.isCreation = !id;
            this.file_data = null;
            this.init(id);
        });
    }

    init(id){
        if(!this.isCreation) {
            this._staffService.getFile(id)
                .subscribe((data : any) => {
                    this._model = data;
                    this.title = this._model.name;
                    this.form.controls['name'].setValue(this._model.name);
                    this.form.controls['description'].setValue(this._model.description);
                    this._staffService.getFileRevisions(id)
                        .subscribe((result : any) => {
                            this.revisions = result;
                            this.isMultipleVersions = !this.isCreation &&  this.revisions.length > 1;
                            this._cd.markForCheck();
                        });
                });
        }
        else{
            this.title = "Nouveau fichier";
        }
    }

    public addRevision(){
        if(this.file_data){
            this.file_data.append('id', this._model.id);
            this._staffService.uploadFile(this.file_data)
                .subscribe((data : any) => {
                    this._dialogService.openInfoDialog({severity: SeverityEnum.INFO, message: 'Modifications enregistrées avec succès'});
                    this.file_data = null;
                    this.fileSelectorElement.nativeElement.value = '';
                    if (this.isCreation) {
                        this._router.navigate([UiPath.staff.documents.list]);
                    }
                    else{
                        this.init(this._model.id);
                    }
                });
        }
    }

    public downloadRevision(revision){
        this._staffService.downloadFile(revision.link).subscribe(
			(response:any) => {
			let blob:any = new Blob([response], { type: this._model.type });
			fileSaver.saveAs(blob, this._model.name);
        });
    }

    public deleteRevision(revision){
        this._staffService.deleteRevision(revision.fileId, revision.version)
            .subscribe((data : any) => this.init(this._model.id));
    }

    public fileChange(index,event) {
        let folderPath = sessionStorage.getItem("actualFolderPath");
        let update = '';
        if(this.revisions){
            update = update+(this.revisions.length+1);
        }
        else{
            update = '1';
        }
        const fileList: FileList = event.target.files;
        //check whether file is selected or not
        if (fileList.length > 0) {
            const file = fileList[0];
            //max file size is 10 mb
            if((file.size/1048576)<=10)
            {
              let formData = new FormData();
              formData.append('file', file, file.name);
              formData.append('type', file.type);
              formData.append('tz',new Date().toISOString());
              formData.append('update', update);
              formData.append('path', folderPath);
              formData.append('service','televerserFichier');

              if(!this.form.controls['name'].value){
                this.form.controls['name'].setValue(file.name);
              }

              this.file_data=formData;
              
            }else{
              this.fileSelectorElement.nativeElement.value = '';
              this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: 'La taille du fichier dépasse 10 MB. Veuillez sélectionner un fichier de moins de 10 MB'});
            } 
        }
    }

    public onSubmit():void {
        let folderId = sessionStorage.getItem("actualFolderId");
        let folderPath = sessionStorage.getItem("actualFolderPath");
        if(folderId && folderPath){
            if (this.form.valid) {
                let name : string = this.form.controls['name'].value,
                    description : string = this.form.controls['description'].value;
                    
                if (this.isCreation) {
                    this._staffService.addFile(name, folderId, description, folderPath)
                        .subscribe((data : any) => this._onAfterUpdate(data));
                } else {
                    this._staffService.updateFile(this._model.id, name, folderId, description)
                        .subscribe((data : any) => this._onAfterUpdate(data));
                }
            }
        }
    }

    private _onAfterUpdate(data: any) {
        if (data && data['message']) {
            this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: data['message']});
        } else {
            this._model = data;
            if(this.file_data){
                this.file_data.append('id', this._model.id);
                this._staffService.uploadFile(this.file_data)
                    .subscribe((data : any) => {
                        this._dialogService.openInfoDialog({severity: SeverityEnum.INFO, message: 'Modifications enregistrées avec succès'});
                        this.file_data = null;
                        if (this.isCreation) {
                            this._router.navigate([UiPath.staff.documents.list]);
                        }
                        else{
                            this.init(this._model.id);
                        }
                    });
            }
            else{
                this._dialogService.openInfoDialog({severity: SeverityEnum.INFO, message: 'Modifications enregistrées avec succès'});
                
                if (this.isCreation) {
                    this._router.navigate([UiPath.staff.documents.list]);
                }
                else{
                    this.init(this._model.id);
                }
            }
        }
    }
}