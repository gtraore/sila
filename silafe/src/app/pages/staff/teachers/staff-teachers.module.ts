import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { SharedModule } from '../../../shared/shared.module';
import { StaffTeachersComponent } from './staff-teachers.component';
import { StaffTeacherComponent } from './staff-teacher.component';

export const routes = [
    { path: '', component: StaffTeachersComponent, pathMatch: 'full' },
    { path: 'new', component: StaffTeacherComponent, data: { breadcrumb: 'Nouveau' }    },
    { path: 'view/:id', component: StaffTeacherComponent, data: { breadcrumb: 'Consultation' }    }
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
        StaffTeachersComponent,
        StaffTeacherComponent,
    ]
})
export class StaffTeachersModule {}
