namespace JsonApi {
	interface IData {
		id?: string;
		type: string;
	}

	type TLinks<TKey extends string> = Record<TKey, string>;

	type TDataLinks = 'self';
	type TDataRelationshipLinks = TDataLinks | 'related';

	type DataLinks = TLinks<TDataLinks>;
	type DataRelationshipLinks = TLinks<TDataRelationshipLinks>;

	interface IDataRelationships<TData extends IData | IData[]> {
		data?: TData;
		links?: DataRelationshipLinks;
	}

	type TDataRelationships<TKey extends string> = Record<
		TKey,
		IDataRelationships<IData | IData[]>
	>;

	type TDataAttributes<TKey extends string> = Record<TKey, any>;

	type DataRelationshipsToMany = IDataRelationships<IData[]>;
	type DataRelationshipsToOne = IDataRelationships<IData>;

	interface Data<
		TAttributes extends TDataAttributes<string>,
		TRelationships extends TDataRelationships<string> | null,
	> extends IData {
		attributes: TAttributes;
		relationships?: TRelationships;
		meta?: any;
		links?: DataLinks;
	}

	interface Payload<
		TData extends Data<TDataAttributes<string>, TDataRelationships<string> | null>,
		TIncludes extends
			| Data<TDataAttributes<string>, TDataRelationships<string> | null>[]
			| null,
	> {
		jsonapi: {
			version: string;
		};
		data: TData;
		included?: TIncludes;
		links: DataLinks;
	}

	interface Response<
		TPayload extends Payload<
			Data<TDataAttributes<string>, TDataRelationships<string> | null>,
			Data<TDataAttributes<string>, TDataRelationships<string> | null>[] | null
		>,
	> {
		data: TPayload;
		status: number;
		statusText: string;
	}

	interface LaravelErrorResponse {
		data: {
			message: string;
		};
	}

	interface Error {
		errors: {
			status?: string;
			title?: string;
			detail?: string;
			source?: {
				pointer?: string;
			};
		}[];
	}

	type ErrorResponseData = LaravelErrorResponse | Error;

	interface ErrorResponse {
		data: ErrorResponseData;
		status: number;
		statusTest: string;
	}
}
