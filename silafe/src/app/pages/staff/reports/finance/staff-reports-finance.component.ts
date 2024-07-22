import { 
    ChangeDetectionStrategy,
    Component, 
    Input,
    ViewEncapsulation 
} from '@angular/core';
import { UserIdleService } from 'angular-user-idle'; 
import { AuthService } from '../../../../services/';

@Component({
    selector: 'app-reports-finance',
    templateUrl: './staff-reports-finance.component.html',
    styleUrls: ['./staff-reports-finance.component.scss'],
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffReportsFinanceComponent {

    public title: string;

    constructor(
        private _userIdleService: UserIdleService,
        private _authService: AuthService) {
            this.title = "Rapports Finance";
        }

    ngAfterViewInit() {
	
    }
}
