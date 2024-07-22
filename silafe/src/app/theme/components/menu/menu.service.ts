import { Injectable } from '@angular/core';
import { Router } from '@angular/router';
import { Location } from '@angular/common';
import { AuthService } from '../../../services';
import { Menu } from './menu.model';
import { 
    ManagerMenu,
    AdministratorMenu,
    FinancialMenu,
    ProviseurMenu,
    PrimaryMenu,
    SecondaryMenu,
    SystemMenu,
    NursingMenu,
    TeachingMenu
} from './menu';

@Injectable()
export class MenuService {

    private _menus: Array<Menu>;

    constructor(
        private location: Location,
        private router: Router,
        private _authService: AuthService) {
            if (this._authService.isManager()) {
                this._menus = ManagerMenu;
            } else if (this._authService.isAdministrator()) {
                this._menus = AdministratorMenu;
            }else if (this._authService.isFinancial()) {
                this._menus = FinancialMenu;
            }else if (this._authService.isProviseur()) {
                this._menus = ProviseurMenu;
            }else if (this._authService.isPrimary()) {
                this._menus = PrimaryMenu;
            }else if (this._authService.isSecondary()) {
                this._menus = SecondaryMenu;
            }else if (this._authService.isSystem()) {
                this._menus = SystemMenu;
            } else if (this._authService.isNursing()) {
                this._menus = NursingMenu;
            }else if (this._authService.isTeaching()) {
                this._menus = TeachingMenu;
            }
    }
        
    public getVerticalMenuItems(): Array<Menu> {
        return this._menus;
    }

    public getHorizontalMenuItems(): Array<Menu> {
        return this._menus;
    }

    public expandActiveSubMenu(menu:Array<Menu>){
        let url = this.location.path();
        let routerLink = url;
        let activeMenuItem = menu.filter(item => item.routerLink === routerLink);
        if(activeMenuItem[0]){
            let menuItem = activeMenuItem[0];
            while (menuItem.parentId != 0){    
                let parentMenuItem = menu.filter(item => item.id == menuItem.parentId)[0];
                menuItem = parentMenuItem;
                this.toggleMenuItem(menuItem.id);
            }
        }
    }

    public toggleMenuItem(menuId){
        let menuItem = document.getElementById('menu-item-'+menuId);
        let subMenu = document.getElementById('sub-menu-'+menuId);    
        if(subMenu){
            if(subMenu.classList.contains('show')){
                subMenu.classList.remove('show');
                menuItem.classList.remove('expanded');
            }
            else{
                subMenu.classList.add('show');
                menuItem.classList.add('expanded');
            }            
        }
    }

    public closeOtherSubMenus(menu:Array<Menu>, menuId){
        let currentMenuItem = menu.filter(item => item.id == menuId)[0]; 
        if(currentMenuItem.parentId == 0 && !currentMenuItem.target){
            menu.forEach(item => {
                if(item.id != menuId){
                    let subMenu = document.getElementById('sub-menu-'+item.id);
                    let menuItem = document.getElementById('menu-item-'+item.id);
                    if(subMenu){
                        if(subMenu.classList.contains('show')){
                            subMenu.classList.remove('show');
                            menuItem.classList.remove('expanded');
                        }                            
                    } 
                }
            });
        }
    }

    public closeAllSubMenus(){
        let menu = document.getElementById("vertical-menu");
        if(menu){
            for (let i = 0; i < menu.children[0].children.length; i++) {
                let child = menu.children[0].children[i];
                if(child){
                    if(child.children[0].classList.contains('expanded')){
                            child.children[0].classList.remove('expanded');
                            child.children[1].classList.remove('show');
                    }
                }
            }
        }
    }
}
