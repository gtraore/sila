import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { SharedModule } from '../../../shared/shared.module';
import { StaffLevelsComponent } from './staff-levels.component';
import { StaffLevelComponent } from './staff-level.component';

export const routes = [
    { path: '', component: StaffLevelsComponent, pathMatch: 'full' },
    { path: 'new', component: StaffLevelComponent, data: { breadcrumb: 'Nouveau' }    },
    { path: 'view/:id', component: StaffLevelComponent, data: { breadcrumb: 'Consultation' }    }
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
        StaffLevelsComponent,
        StaffLevelComponent,
    ]
})
export class StaffLevelsModule {}
