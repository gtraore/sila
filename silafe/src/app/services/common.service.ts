import { HttpClient, HttpHeaders } from '@angular/common/http';
import { map } from 'rxjs/operators/map';

export abstract class CommonService {
    
    public headers: any = new HttpHeaders({ 'Content-Type': 'application/json' });

    constructor(public url: string, public http: HttpClient) {
    }

    login(id: string, password: string, token: string){
        let params = { 
            "service" : "connecter", 
            "identifiant" : id, 
            "motDePasse" : password,
            "response": token
        };
        return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
    }

    retrievePassword(userIdentifier : string, userEmail : string) {
        let params = { 
            "service" : "recupererMotDePasse", 
            "identifiant" : userIdentifier, 
            "email" : userEmail 
        };
        return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
    }
}