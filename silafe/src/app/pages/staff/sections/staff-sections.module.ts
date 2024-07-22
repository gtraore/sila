import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { SharedModule } from '../../../shared/shared.module';
import { StaffSectionsComponent } from './staff-sections.component';
import { StaffSectionComponent } from './staff-section.component';

export const routes = [
    { path: '', component: StaffSectionsComponent, pathMatch: 'full' },
    { path: 'new', component: StaffSectionComponent, data: { breadcrumb: 'Nouvelle' }    },
    { path: 'view/:id', component: StaffSectionComponent, data: { breadcrumb: 'Consultation' }    }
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
        StaffSectionsComponent,
        StaffSectionComponent,
    ]
})
export class StaffSectionsModule {}
