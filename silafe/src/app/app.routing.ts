import { Routes, RouterModule, PreloadAllModules  } from '@angular/router';
import { ModuleWithProviders } from '@angular/core';

import { AppComponent } from './app.component';
import { PagesComponent } from './pages/pages.component';
import { NotFoundComponent } from './pages/errors/not-found/not-found.component';
import { ErrorComponent } from './pages/errors/error/error.component';
import { UiPath } from './pages/ui-path';
import { AuthorityEnum, AuthRoleGuardService } from './services/';

export const routes: Routes = [
    { 
        path: '', 
        loadChildren: './pages/staff/staff.module#StaffModule', 
    },
    { 
        path: 'home', 
        loadChildren: './pages/home/home.module#HomeModule', 
    },
    {
        path: 'staff',
        loadChildren: './pages/staff/staff.module#StaffModule', 
    },
    { 
        path: UiPath.error, 
        component: ErrorComponent 
    },
    { 
        path: '**', 
        component: NotFoundComponent 
    }
];

export const routing: ModuleWithProviders = RouterModule.forRoot(routes, {
   preloadingStrategy: PreloadAllModules,  // <- comment this line for activate lazy load
   // useHash: true
});