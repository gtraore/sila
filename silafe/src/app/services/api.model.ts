export interface ApiInput {
    Token?: string;   // generated Token for each user that will allowed to send request
    Lang?: string;    // Language
    Data?: any;       // Angular model corresponding to backend.Api.DTO
    PayLoad?: any;    // Payload of request
}

export class ApiInputBuilder {
	static build(object): ApiInput {
		return {
            Token: object.Token,
            // Lang: TBD,
            Data: object.Data,
            // PayLoad: TBD,
        };
	}
}

export interface ApiResponse {
    Response?: string;
    Message?: string;
    Code?: number;    // Server code
    Data?: any;       // backen.Api.DTO (corresponding/mapped to angular Model)
}