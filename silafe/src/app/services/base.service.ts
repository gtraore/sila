import { Injectable, Inject } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';

import { APP_CONFIG, IAppConfig } from '../app.config';
import { ApiInput, ApiResponse, ApiInputBuilder} from './api.model';

@Injectable()
export class BaseService {

    public static AUTH_TOKEN = 'sila.access_token';

    constructor(
        @Inject(APP_CONFIG) private _appConfig: IAppConfig, 
        private _httpClient: HttpClient) {

    }

    get(url: string): Observable<ApiResponse> {
        return this._httpClient.get<ApiResponse>(this._prependApiEndpoint(url));
    }

    put(url: string, data: any): Observable<ApiResponse> {
        return this._httpClient.put<ApiResponse>(this._prependApiEndpoint(url), 
            ApiInputBuilder.build({data: data, Token: sessionStorage.getItem(BaseService.AUTH_TOKEN)}));
    }

    post(url: string, data: any): Observable<ApiResponse> {
        return this._httpClient.post<ApiResponse>(this._prependApiEndpoint(url), 
            ApiInputBuilder.build({data: data, Token: sessionStorage.getItem(BaseService.AUTH_TOKEN)}));
    }

    delete(url: string, id: any): Observable<ApiResponse> {
        return this._httpClient.delete(`${this._prependApiEndpoint(url)}/${id}`);
    }

    private _prependApiEndpoint(url: string): string {
        return `${this._appConfig.apiEndPoint}${url}`
    }

}