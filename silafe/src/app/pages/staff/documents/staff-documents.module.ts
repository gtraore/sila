import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { SharedModule } from '../../../shared/shared.module';
import { StaffDocumentsComponent } from './staff-documents.component';
import { StaffFolderComponent } from './staff-folder.component';
import { StaffFileComponent } from './staff-file.component';

export const routes = [
    { path: '', component: StaffDocumentsComponent, pathMatch: 'full' },
    { path: 'newFolder', component: StaffFolderComponent, data: { breadcrumb: 'Nouveau dossier' }    },
    { path: 'viewFolder/:id', component: StaffFolderComponent, data: { breadcrumb: 'Consultation dossier' }    },
    { path: 'newFile', component: StaffFileComponent, data: { breadcrumb: 'Nouveau fichier' }    },
    { path: 'viewFile/:id', component: StaffFileComponent, data: { breadcrumb: 'Consultation fichier' }    }
];

@NgModule({
    imports: [
        CommonModule,
        RouterModule.forChild(routes),
        FormsModule,
        ReactiveFormsModule,
        SharedModule
    ],
    declarations: [
        StaffDocumentsComponent,
        StaffFolderComponent,
        StaffFileComponent
    ]
})
export class StaffDocumentsModule {}
