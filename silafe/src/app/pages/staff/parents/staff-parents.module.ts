import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { SharedModule } from '../../../shared/shared.module';
import { ParentsComponent } from './staff-parents.component';
import { ParentComponent } from './staff-parent.component';

export const routes = [
    { path: '', component: ParentsComponent, pathMatch: 'full' },
    { path: 'new', component: ParentComponent, data: { breadcrumb: 'Nouveau' }    },
    { path: 'view/:id', component: ParentComponent, data: { breadcrumb: 'Consultation' }    }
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
        ParentsComponent,
        ParentComponent,
    ]
})
export class StaffParentsModule {}
