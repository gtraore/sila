import { 
    ChangeDetectionStrategy,
    ChangeDetectorRef,
    Component, 
    ViewChild, 
    ViewEncapsulation ,
    ElementRef 
} from '@angular/core';
import { FormBuilder, FormGroup } from '@angular/forms';
import { fromEvent } from 'rxjs';
import { combineLatest } from 'rxjs/observable/combineLatest';
import { startWith } from 'rxjs/operators/startWith';
import { debounceTime } from 'rxjs/operators/debounceTime';
import { distinctUntilChanged } from 'rxjs/operators/distinctUntilChanged';
import { MessageService } from '../../../services/message.service';
import { BaseTableComponent } from '../../common/base-table.component';
import { AppSettings } from '../../../app.settings';
import { Settings } from '../../../app.settings.model';
import { Router } from '@angular/router';
import { StaffService } from '../../../services/staff.service';
import { AuthService } from '../../../services/auth.service';
import { LevelStatus, File, Folder } from '../../../models/sila.model';
import * as fileSaver from 'file-saver';
import { UiPath } from '../../ui-path';

@Component({
    templateUrl: './staff-documents.component.html',
    styleUrls: ['./staff-documents.component.scss'],
    providers: [ StaffService ] ,
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffDocumentsComponent {
    
    @ViewChild('name') name: ElementRef;
    public settings: Settings;
    public title: string;
    public path: string;
    public loadingIndicator: boolean = true;
    public searchForm: FormGroup;
    public sections: Array<any>;
    public page:any;
    public showSearch:boolean = false;
    public consultationMode:boolean = false;
    public viewType:string = 'grid';

    public statusList = [
        {code: LevelStatus.All, name: 'Tous les statuts'},
        {code: LevelStatus.Active, name: 'Actif'},
        {code: LevelStatus.Inactive, name: 'Inactif'}
    ];
    
    public folders: Array<Folder>;
    public files: Array<File>;
    
    constructor(
        public appSettings: AppSettings, 
        protected _cd: ChangeDetectorRef,
        private _router: Router, 
        protected _formBuilder: FormBuilder,
        private _staffService: StaffService,
        private _authService: AuthService) {
        this.searchForm = this._formBuilder.group({
            name: null
        });
        this.settings = this.appSettings.settings;
        this.title = "Documents";
    }

    ngOnInit() {
        this.initFolder();
		
        combineLatest(
            fromEvent(this.name.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null))
        )
        .subscribe((
            [
                eventName
            ]) => {
            this.searchForm.patchValue({
                name: eventName ? eventName['target'].value : null
            }, {emitEvent: false});
            let criteria = this.searchForm.value;
            this._search(criteria);
            this._cd.markForCheck();
        });
    }

    protected _search(criteria: any){
        if(this.isRootFolder){
            this._staffService.findRootFolders(criteria.name).subscribe(folders => {
                this.folders = folders;
                this._cd.markForCheck();
            });  
        }
        else{
            let folderId = sessionStorage.getItem("actualFolderId");
            this._staffService.findFolders(folderId, criteria.name).subscribe(folders => {
                this.folders = folders;
                this._cd.markForCheck();
            });    
            this._staffService.findFiles(folderId, criteria.name).subscribe(files => {
                this.files = files;
                this._cd.markForCheck();
            }); 
        }
    }

    public initFolder(){
        this.searchForm.controls['name'].setValue(null);
        let folderId = sessionStorage.getItem("actualFolderId");
        if(folderId){
            let folderAccessMode = sessionStorage.getItem("actualFolderAccessMode");
            if(folderAccessMode == "view"){
                this.consultationMode = true;
            }
            else{
                this.consultationMode = false;
            }
            this.getFolders(folderId);
            this.getFiles(folderId);
        }
        else{
            this.getRootFolders(this._authService.getUserAccess());
        }
    }

    public navigateFolder(folder) {
        if(folder.accessMode){
            sessionStorage.setItem("actualFolderAccessMode", folder.accessMode);
            if(folder.accessMode == "view"){
                this.consultationMode = true;
            }
            else{
                this.consultationMode = false;
            }
        }

        this.searchForm.controls['name'].setValue(null);
        sessionStorage.setItem("actualFolderId", folder.id);
        sessionStorage.setItem("actualFolderName", folder.name);
        this.path = this.path + folder.name + "/";
        sessionStorage.setItem("actualFolderPath", this.path);

        if(folder.folderId){
            sessionStorage.setItem("parentFolder", folder.folderId);
        }
        else{
            sessionStorage.removeItem("parentFolder");
        }
        this.getFolders(folder.id);
        this.getFiles(folder.id);
    }

    public navigateRootFolders(): void {
        this.searchForm.controls['name'].setValue(null);
        sessionStorage.removeItem("actualFolderId");
        sessionStorage.removeItem("actualFolderName");
        sessionStorage.removeItem("actualFolderPath");
        sessionStorage.removeItem("parentFolder");
        sessionStorage.removeItem("actualFolderAccessMode");
        this.getRootFolders(this._authService.getUserAccess());
    }

    public navigateParentFolders(): void {
        this.searchForm.controls['name'].setValue(null);
        let folderId = sessionStorage.getItem("parentFolder");
        let folderName = sessionStorage.getItem("actualFolderName");
        if(folderName){
            this.path = this.path.replace(folderName + "/", "");
            sessionStorage.setItem("actualFolderPath", this.path);
        }
        if(folderId){
            this._staffService.getFolder(folderId).subscribe((folder : any) => {
                sessionStorage.setItem("actualFolderId", folder.id);
                sessionStorage.setItem("actualFolderName", folder.name);
                if(folder.accessMode){
                    sessionStorage.setItem("actualFolderAccessMode", folder.accessMode);
                    if(folder.accessMode == "view"){
                        this.consultationMode = true;
                    }
                    else{
                        this.consultationMode = false;
                    }
                }
        
                if(folder.folderId){
                    sessionStorage.setItem("parentFolder", folder.folderId);
                }
                else{
                    sessionStorage.removeItem("parentFolder");
                }
                this.getFolders(folder.id);
                this.getFiles(folder.id);
            });
        }
        else{
            sessionStorage.removeItem("actualFolderId");
            sessionStorage.removeItem("actualFolderName");
            sessionStorage.removeItem("actualFolderPath");
            sessionStorage.removeItem("parentFolder");
            sessionStorage.removeItem("actualFolderAccessMode");
            this.getRootFolders(this._authService.getUserAccess());
        }   
    }

    get isRootFolder(){
        let folderId = sessionStorage.getItem("actualFolderId");
        if(folderId){
            return false;
        }
        else{
            return true;
        }
    }

    public downloadFile(file){
        this._staffService.downloadFile(file.link).subscribe(
			(response:any) => {
			let blob:any = new Blob([response], { type: file.type });
			fileSaver.saveAs(blob, file.name);
        });
    }

    public openFolder(selectedRow) {
        this._router.navigate([`${UiPath.staff.documents.viewFolder}/${selectedRow.id}`]);
    }

    public openFile(selectedRow) {
        this._router.navigate([`${UiPath.staff.documents.viewFile}/${selectedRow.id}`]);
    }

    public newFolder() {
        this._router.navigate([UiPath.staff.documents.addFolder]);
    }

    public newFile() {
        this._router.navigate([UiPath.staff.documents.addFile]);
    }

    public getRootFolders(access: string): void {
        this._staffService.getRootFolders(access).subscribe(folders => {
            this.folders = folders;
            this.files = [];
            this.path = "/";
            this._cd.markForCheck();
        });    
    }

    public getFolders(folderId: string): void {
        this._staffService.getFolders(folderId).subscribe(folders => {
            this.folders = folders;
            let folderPath = sessionStorage.getItem("actualFolderPath");
            this.path = folderPath;
            this._cd.markForCheck();
        });    
    }
    public deleteFolder(folder:Folder){
       this._staffService.deleteFolder(folder.id).subscribe(id => this.initFolder());
    }

    public getFiles(folderId: string): void {
        this._staffService.getFiles(folderId).subscribe(files => {
            this.files = files;
            this._cd.markForCheck();
        });    
    }
    public deleteFile(file:File){
       this._staffService.deleteFile(file.id).subscribe(id => this.initFolder());
    }
}
