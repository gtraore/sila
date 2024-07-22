import { 
    ChangeDetectionStrategy,
    Component, 
    Input,
    ViewEncapsulation 
} from '@angular/core';
import { UserIdleService } from 'angular-user-idle'; 
import { AuthService } from '../../../services/';

@Component({
    selector: 'app-savings',
    templateUrl: './staff-savings.component.html',
    styleUrls: ['./staff-savings.component.scss'],
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffSavingsComponent {

    public title: string;

    constructor(
        private _userIdleService: UserIdleService,
        private _authService: AuthService) {
            this.title = "Sauvegardes";
        }

    ngAfterViewInit() {
	
    }
}
