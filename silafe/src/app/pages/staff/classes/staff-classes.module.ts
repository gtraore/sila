import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { SharedModule } from '../../../shared/shared.module';
import { StaffClassesComponent } from './staff-classes.component';
import { StaffClassComponent } from './staff-class.component';

export const routes = [
    { path: '', component: StaffClassesComponent, pathMatch: 'full' },
    { path: 'new', component: StaffClassComponent, data: { breadcrumb: 'Nouvelle' }    },
    { path: 'view/:id', component: StaffClassComponent, data: { breadcrumb: 'Consultation' }    }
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
        StaffClassesComponent,
        StaffClassComponent,
    ]
})
export class StaffClassesModule {}
